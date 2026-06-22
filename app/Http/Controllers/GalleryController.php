<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Landing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
       $query = Gallery::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('category', 'LIKE', "%{$search}%")
                ->orWhere('author', 'LIKE', "%{$search}%");
            });
        }

        $galleries = $query->latest()->paginate(10)->withQueryString();

        return view('admin.publication.addpicture', compact('galleries'));
    }


    public function store(Request $request)
    {
        $request->validate([
        'title'         => 'required',
        'category'      => 'required',
        'image'         => 'required|image|mimes:jpeg,png,jpg',
        'published_at'  => 'required|date',
        ]);


        $gallery = new Gallery();

        $gallery->title = $request->title;
        $gallery->category = $request->category;
        $gallery->author = Auth::user()->name;
        $gallery->published_at = $request->published_at;
        $gallery->status = $request->status ?? 'published';

        $gallery->is_pinned = ($request->category === 'Infrastruktur' && $request->has('is_pinned')) ? 1 : 0;

        if ($request->hasFile('image')) {
        $gallery->image = $request->file('image')->store('gallery', 'public');
        }

        $gallery->save();

        return back()->with('success', 'Foto berhasil ditambahkan!');
    }


    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);


        $request->validate([
            'title' => 'required|string|max:255',
            'category'=> 'required',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg',
        ]);

        $gallery->title = $request->title;
        $gallery->category = $request->category;
        $gallery->published_at = $request->published_at;
        $gallery->status  = $request->status;


        $gallery->is_pinned = ($request->category === 'Infrastruktur' && $request->is_pinned == '1') ? 1 : 0;

        if ($request->hasFile('image')) {

        if ($gallery->image && \Storage::disk('public')->exists($gallery->image)) {
        \Storage::disk('public')->delete($gallery->image);
        }

        $gallery->image = $request->file('image')->store('gallery', 'public');
        }


        $gallery->save();

        return back()->with('success', 'Data Berhasil Diperbarui!');
    }


    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);


        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus!');
    }

    public function gallerypic(Request $request)
    {
        $categories = \App\Models\Gallery::where('status', 'published')
                        ->select('category')
                        ->distinct()
                        ->whereNotNull('category')
                        ->get();

        $query = \App\Models\Gallery::where('status', 'published');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $galleries = $query->latest('published_at')
                        ->paginate(9)
                        ->withQueryString();

        $socials = landing::all();

        return view('user.publikasi.galerifoto', compact('galleries', 'socials', 'categories'));
    }
}
