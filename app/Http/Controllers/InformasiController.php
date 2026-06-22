<?php

namespace App\Http\Controllers;

use App\Models\InformationRequest;
use App\Models\Informasi;
use App\Models\File;
use App\Models\News;
use App\Models\Landing;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;


class InformasiController extends Controller
{
    public function index(Request $request){
       $query = Informasi::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('nik', 'LIKE', "%{$search}%");
            });
        }

        $requests = $query->latest()->get();

        return view('admin.layanan.permohonaninformasipublik', compact('requests'));
    }


    // Menyimpan data permohonan baru
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name'            => 'required|string|max:255',
            'nik'             => 'required|digits:16',
            'email'           => 'required|email',
            'phone'           => 'required',
            'institution'     => 'required',
            'address'         => 'required',
            'rincian'         => 'required',
            'tujuan'          => 'required',
            'ktp_path'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'permohonan_path' => 'required|mimes:pdf|max:5120',
        ]);



        // Upload File KTP
        $ktpPath = $request->file('ktp_path')->store('permohonan/ktp', 'public');

        // Upload File Dokumen Permohonan
        $permohonanPath = $request->file('permohonan_path')->store('permohonan/dokumen', 'public');

        Informasi::create([
            'name'            => $request->name,
            'nik'             => $request->nik,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'institution'     => $request->institution,
            'address'         => $request->address,
            'ktp_path'        => $ktpPath,
            'rincian'         => $request->rincian,
            'tujuan'          => $request->tujuan,
            'permohonan_path' => $permohonanPath,
        ]);

        return redirect()->back()->with('success', 'Permohonan berhasil dikirim!');
    }


    public function update(Request $request, $id)
    {
        $informasi = Informasi::findOrFail($id);

        $request->validate([
            'name'            => 'required|string|max:255',
            'nik'             => 'required|digits:16',
            'email'           => 'required|email',
            'phone'           => 'required',
            'institution'     => 'required',
            'address'         => 'required',
            'rincian'         => 'required',
            'tujuan'          => 'required',
            'ktp_path'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'permohonan_path' => 'nullable|mimes:pdf|max:5120',
        ]);

        $data = $request->only(['name', 'nik', 'email', 'phone', 'institution', 'address','rincian',
        'tujuan']);

        // Cek jika ada file KTP baru
        if ($request->hasFile('ktp_path')) {
            Storage::disk('public')->delete($informasi->ktp_path);
            $data['ktp_path'] = $request->file('ktp_path')->store('permohonan/ktp', 'public');
        }

        // Cek jika ada file Permohonan baru
        if ($request->hasFile('permohonan_path')) {
            Storage::disk('public')->delete($informasi->permohonan_path);
            $data['permohonan_path'] = $request->file('permohonan_path')->store('permohonan/dokumen', 'public');
        }

        $informasi->update($data);

        return redirect()->back()->with('success', 'Data permohonan berhasil diperbarui!');
    }


    // Menghapus data
    public function destroy($id)
    {
        $data = Informasi::findOrFail($id);

        // Hapus file dari storage
        Storage::disk('public')->delete([$data->ktp_path, $data->permohonan_path]);

        $data->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }


    public function showprosedure(){
        $socials = landing::all();
        return view('user.layanan.prosedurpelayanan', compact('socials'));
    }

    public function daftarinfromasi(){
         $groupedRequests = File::all()->groupBy('category');
         $socials = landing::all();

         $news = News::latest()->take(5)->get();
        return view('user.layanan.daftarinformasipublik', compact('groupedRequests','news', 'socials'));
    }

    public function showpermohonaninformasi(){
        $socials = landing::all();

        return view('user.layanan.permohonaninformasi', compact('socials'));
    }




    public function showsurvey(){
        $news = \App\Models\News::latest()->take(3)->get();
        $socials = landing::all();
        return view('user.layanan.surveydansaran', compact('news', 'socials'));
    }
}
