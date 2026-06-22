<?php

namespace App\Http\Controllers;

use App\Models\Landing; // Model untuk tabel socials
use App\Models\Banner;
use App\Models\About;
use App\Models\Gallery;
use App\Models\User;
use App\Models\News;
use App\Models\Video;
use App\Models\Gratifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class LandingController extends Controller
{
    public function index()
    {
        $socials = Landing::all();
        $banners = Banner::all();
        $tentang = About::first() ?? new About();

        $gratifikasi = Gratifikasi::first();

        return view('admin.management.konten', compact('socials', 'banners', 'tentang', 'gratifikasi', ));
    }



    // --- LOGIKA ABOUT ---
    public function updateAbout(Request $request)
    {
        $about = About::first() ?: new About();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($about->image) { Storage::disk('public')->delete($about->image); }
            $validated['image'] = $request->file('image')->store('about', 'public');
        }

        $about->fill($validated);
        $about->save();
        return redirect()->back()->with('success', 'Tentang Kami diperbarui.');
    }

    // --- LOGIKA BANNER ---
    public function storeBanner(Request $request)
    {
        $request->validate([
            'banners.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ]);

        if ($request->hasFile('banners')) {
            foreach ($request->file('banners') as $file) {
                Banner::create([
                    'image' => $file->store('banners', 'public'),
                    'title' => $request->title ?? '',
                    'description' => $request->description ?? '',
                    'is_active' => true
                ]);
            }
        }
        return redirect()->back()->with('success', 'Banner ditambahkan.');
    }

    public function destroyBanner($id)
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image) { Storage::disk('public')->delete($banner->image); }
        $banner->delete();
        return redirect()->back()->with('success', 'Banner dihapus.');
    }

    // --- LOGIKA SOCIALS ---
    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required',
            'url' => 'required|url',
        ]);

        $username = basename(rtrim($validated['url'], '/'));

        landing::create([
            'platform' => $validated['platform'],
            'url' => $validated['url'],
            'username' => $username,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->back()->with('success', 'Sosial media ditambahkan');
    }

    public function destroy($id)
    {
        landing::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Sosial media dihapus.');
    }

    public function home()
    {
        $banners = Banner::where('is_active', true)->get();
        $socials = landing::where('is_active', true)->get();
        $tentang = About::first();

        $gratifikasi = \App\Models\Gratifikasi::where('is_active', 1)->first();


        $hotNews = \App\Models\News::where('tagcategory', 'hot_news')
                                    ->where('status', 'published')
                                    ->latest()
                                    ->take(3)
                                    ->get();

        $latestNews = News::whereRaw('TRIM(category) = ?', ['Balai Berita'])
                    ->where('status', 'published')
                    ->latest()
                    ->paginate(6);

        $infrastrukturGalleries = Gallery::where('category', 'Infrastruktur')
                                ->where('status', 'published')
                                ->where('is_pinned', 1)
                                ->latest('published_at')
                                ->get();

        $pinnedVideo = Video::where('status', 'published')
                        ->where('is_pinned', true)
                        ->first();


    if (!$pinnedVideo) {
        $pinnedVideo = Video::where('status', 'published')->latest()->first();
    }


    $pinnedId = $pinnedVideo ? $pinnedVideo->id : 0;
    $videos = Video::where('status', 'published')
                    ->where('id', '!=', $pinnedId)
                    ->latest()
                    ->paginate(9);


        return view('landingpage', compact('banners', 'socials', 'tentang', 'hotNews', 'latestNews', 'infrastrukturGalleries','pinnedVideo', 'videos','gratifikasi'));
    }



    public function userManagement()
    {
        $users = \App\Models\User::all();
        return view('admin.management.user', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,superadmin'
        ]);

        \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'] === 'admin' ? 1 : 2
        ]);

        return redirect()->back()->with('success', 'User baru ditambahkan.');
    }

    public function updateUser(Request $request, $id)
    {
        // Mengambil data user berdasarkan ID
        $user = \App\Models\User::findOrFail($id);

        // Validasi data input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id, // Mengabaikan email milik user ini sendiri
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,superadmin'
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Update password hanya jika kolom diisi
        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        // Pemetaan role (Pastikan tipe data di DB sesuai)
        $user->role = ($validated['role'] === 'admin') ? 1 : 2;

        $user->save();

        return redirect()->back()->with('success', 'Data personil berhasil diperbarui.');
    }

    public function userdestroy($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();
        return redirect()->back()->with('success', 'User dihapus.');
    }

    public function showallnews()
    {
        $latestNews = News::where('status', 'published')
        ->orderBy('published_at', 'desc')
        ->take(6)
        ->get();

        return view('landingpage', compact('latestNews'));
    }




    public function updateGratifikasi(Request $request)
    {
            $request->validate([
                'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
                'is_active' => 'required'
            ]);

            $gratifikasi = Gratifikasi::first() ?? new Gratifikasi();

            if ($request->hasFile('image')) {
                // Hapus file lama jika ada
                if ($gratifikasi->image) {
                    Storage::disk('public')->delete($gratifikasi->image);
                }
                $path = $request->file('image')->store('gratifikasi', 'public');
                $gratifikasi->image = $path;
            }

            $gratifikasi->is_active = $request->is_active;
            $gratifikasi->save();

            return redirect()->back()->with('success', 'Data Anti-Gratifikasi berhasil diperbarui!');
    }

    public function showVisi(){
        $socials = landing::all();
        return view('user.profile.visimisi', compact('socials'));
    }

    public function showStruktur(){
        $socials = landing::all();
        return view('user.profile.strukturorganisasi', compact('socials'));
    }

    public function showPeta(){
        $socials = landing::all();
        return view('user.profile.petawilayah', compact('socials'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        // Jika keyword kosong, arahkan kembali ke Beranda
        if (empty($query)) {
            return redirect()->route('home');
        }

        // 1. Cari di tabel Berita (News)
        $news = News::where('status', 'published')
                    ->where(function($q) use ($query) {
                        $q->where('judul', 'LIKE', "%{$query}%")
                        ->orWhere('konten', 'LIKE', "%{$query}%")
                        ->orWhere('category', 'LIKE', "%{$query}%");
                    })
                    ->latest()
                    ->get();

        // 2. Cari di tabel Galeri (Gallery)
        $gallery = Gallery::where('status', 'published')
                    ->where(function($q) use ($query) {
                        $q->where('judul', 'LIKE', "%{$query}%")
                        ->orWhere('category', 'LIKE', "%{$query}%");
                    })
                    ->latest()
                    ->get();

        // 3. Cari di tabel Video
        $videos = Video::where('status', 'published')
                    ->where(function($q) use ($query) {
                        $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%");
                    })
                    ->latest()
                    ->get();

        // 4. Cari di halaman statis (About / Tentang Kami)
        $about = About::where('title', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%")
                    ->get();

        // Hitung total hasil
        $totalResults = $news->count() + $gallery->count() + $videos->count() + $about->count();

        // Kirim semua data ke view
        return view('guest.search_results', [
            'query' => $query,
            'news' => $news,
            'gallery' => $gallery,
            'videos' => $videos,
            'about' => $about,
            'totalResults' => $totalResults
        ]);
    }




}
