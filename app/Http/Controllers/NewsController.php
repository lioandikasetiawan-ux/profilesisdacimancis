<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Landing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{

    public function index(Request $request)
    {
        $query = News::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('category', 'LIKE', "%{$search}%")
                ->orWhere('content', 'LIKE', "%{$search}%");
            });
        }

        $news = $query->latest()->paginate(20)->withQueryString();

        return view('admin.publication.news', compact('news'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'title'        => 'required|min:5|max:255',
            'category'     => 'required',
            'content'      => 'required',
            'author'       => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'       => 'required|in:published,draft',
            'tagcategory'  => 'required|in:hot_news,standard',
        ]);


        try {
            $validated['published_at'] = now();
            $validated['views'] = 0;

            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('news', 'public');
            }

            News::create($validated);
            return redirect()->back()->with('success', 'Berita berhasil ditambahkan!');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title'        => 'required|min:5|max:255',
            'category'     => 'required',
            'content'      => 'required',
            'status'       => 'required|in:published,draft',
            'tagcategory'  => 'required|in:hot_news,standard',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            if ($request->hasFile('image')) {
                if ($news->image) {
                    Storage::disk('public')->delete($news->image);
                }
                $validated['image'] = $request->file('image')->store('news', 'public');
            }

            $news->update($validated);
            return redirect()->route('admin.publication.news')->with('success', 'Berita berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        $news->delete();
        return redirect()->back()->with('success', 'Berita berhasil dihapus!');
    }

    public function balaiindex()
    {
        $news = News::whereRaw('TRIM(category) = ?', ['Balai Berita'])
                    ->where('status', 'published')
                    ->latest()
                    ->paginate(6);

        $socials = landing::all();

        return view('user.publikasi.beritabalai', compact('news', 'socials'));
    }

    public function showberitabalai($id)
    {
        $news = News::findOrFail($id);
        $socials = landing::all();

        $sessionKey = 'viewed_news_' . $id;
        if (!session()->has($sessionKey)) {
            $news->increment('views');
            session()->put($sessionKey, true);
        }

        return view('user.publikasi.detail_berita', compact('news', 'socials'));
    }

    public function aboretumindex()
    {
        $aboretum = News::where('category', 'Aboretum')
                        ->where('status', 'published')
                        ->latest()
                        ->paginate(9);

        $socials = landing::all();

         $beritaLainnya = News::where('category', '!=', 'Arboretum')
                        ->where('status', 'published')
                        ->latest()
                        ->take(5)
                        ->get();

        return view('user.publikasi.arboretum', compact('aboretum', 'socials', 'beritaLainnya' ));
    }

    public function showaboretum($id)
    {
        $news = News::findOrFail($id);
        $socials = landing::all();

        $sessionKey = 'viewed_aboretum_' . $id;
        if (!session()->has($sessionKey)) {
            $news->increment('views');
            session()->put($sessionKey, true);
        }

        return view('user.publikasi.detail_berita', compact('news', 'socials'));
    }

    public function showallnews()
    {
        // $news = News::where('status', 'published')
        //             ->latest()
        //             ->paginate(9);
        $news = News::whereRaw('TRIM(category) = ?', ['Balai Berita'])
                    ->where('status', 'published')
                    ->latest()
                    ->paginate(6);
        $socials = landing::all();



        return view('user.publikasi.show_berita', compact('news', 'socials'));
    }


   public function showdetail($id)
    {
        $news = News::findOrFail($id);
        $socials = landing::all();

        $beritaLainnya = News::where('category', $news->category)
                            ->where('id', '!=', $id)
                            ->latest()
                            ->take(5)
                            ->get();

        $sessionKey = 'viewed_news_detail_' . $id;
        if (!session()->has($sessionKey)) {
            $news->increment('views');
            session()->put($sessionKey, true);
        }

        // Pastikan variabel 'beritaLainnya' ikut dikirim
        return view('user.publikasi.detail_berita', compact('news', 'socials', 'beritaLainnya'));
    }
}
