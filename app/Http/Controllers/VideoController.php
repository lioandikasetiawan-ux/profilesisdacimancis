<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Landing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'LIKE', "%{$search}%");
        }

        $videos = $query->latest()->paginate(10)->withQueryString();

        return view('admin.publication.addvid', compact('videos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5',
            'description' => 'required|min:10',
            'youtube_link' => 'required|url',
            'status' => 'required|in:published,draft',
            'is_pinned' => 'nullable | boolean',
        ]);

        Video::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'youtube_link' => $request->youtube_link,
            'status'       => $request->status,
            'is_pinned'    => $request->has('is_pinned'),
            'author'       => Auth::user()->name,
            'published_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Video berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:5',
            'description' => 'required|min:10',
            'youtube_link' => 'required|url',
            'status' => 'required|in:published,draft',
            'is_pinned' => 'nullable|boolean',
        ]);

        $video = Video::findOrFail($id);

        $data = $request->all();

        if ($request->has('is_pinned')) {
            Video::where('is_pinned', true)->where('id', '!=', $id)->update(['is_pinned' => false]);
            $data['is_pinned'] = true;
        } else {
            $data['is_pinned'] = false;
        }

        $video->update($data);

        return redirect()->back()->with('success', 'Video berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        $video->delete();

        return redirect()->back()->with('success', 'Video berhasil dihapus!');
    }


   public function galerividio() {
    $videos = Video::where('status', 'published')
                   ->orderBy('published_at', 'desc')
                   ->paginate(9);

    $socials = landing::all();

    return view('user.publikasi.galerivideo', compact('videos', 'socials'));
    }

}
