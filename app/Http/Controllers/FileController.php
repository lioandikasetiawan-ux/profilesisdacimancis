<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\File;
use Illuminate\View\View;



class FileController extends Controller
{
    public function index(Request $request){
        $query = File::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('category', 'LIKE', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(10)->withQueryString();

        return view('admin.layanan.filedownload', compact('requests'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title'        => 'required|string|max:255',
        'type'         => 'required|in:download,link',
        'category'     => 'required',
        'file_path'    => 'required_if:type,download|nullable|file|mimes:pdf,docx,zip|max:5120',
        'related_link' => 'required_if:type,link|nullable|url',
    ]);

    $data = $request->all();
    $data['author'] = Auth::user()->name;

    if ($request->type === 'download' && $request->hasFile('file_path')) {
        $data['file_path'] = $request->file('file_path')->store('downloads', 'public');
        $data['related_link'] = null;
    } else {
        // SOLUSI: Database Anda tidak membolehkan NULL pada file_path.
        // Kita isi dengan '-' atau teks pendanda karena ini adalah tipe 'link'
        $data['file_path'] = '-';
    }

    File::create($data);
    return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
}

public function update(Request $request, $id)
{
    $file = File::findOrFail($id);

    $request->validate([
        'title'        => 'required|string|max:255',
        'type'         => 'required|in:download,link',
        'category'     => 'required',
        'file_path'    => 'nullable|file|mimes:pdf,docx,zip,jpg,png|max:5120',
        'related_link' => 'required_if:type,link|nullable|url',
    ]);


    $data = $request->all();

    if ($request->type === 'download') {
        if ($request->hasFile('file_path')) {
            if ($file->file_path && $file->file_path !== '-') {
                Storage::disk('public')->delete($file->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('downloads', 'public');
        } else {
            // Jika tidak upload file baru, tetap gunakan file_path lama
            $data['file_path'] = $file->file_path;
        }
        $data['related_link'] = null;
    } else {
        // Jika berubah ke mode Link
        if ($file->file_path && $file->file_path !== '-') {
            Storage::disk('public')->delete($file->file_path);
        }
        $data['file_path'] = '-'; // Set ke tanda strip agar tidak null
    }

    $file->update($data);
    return redirect()->back()->with('success', 'Data berhasil diperbarui!');
}

    public function destroy($id)
    {
        $file = File::findOrFail($id);

        if ($file->file_path) {
            Storage::disk('public')->delete($file->file_path);
        }

        $file->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
