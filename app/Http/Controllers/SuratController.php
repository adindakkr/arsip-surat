<?php

namespace App\Http\Controllers;

use App\Models\KategoriSurat;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $surats = Surat::with('kategori')
            ->when(
                $search,
                fn($q) =>
                $q->where('judul', 'like', "%$search%")
                    ->orWhere('nomor_surat', 'like', "%$search%")
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return view('surat.index', compact('surats'));
    }

    public function create()
    {
        $kategoris = KategoriSurat::all();
        return view('surat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'judul' => 'required|string|max:255',
            'kategori_surat_id' => 'required|exists:kategori_surats,id',
            'file_pdf' => 'required|mimes:pdf|max:2048',
        ]);

        // simpan file
        $file = $request->file('file_pdf')->store('pdfs', 'public');

        // simpan ke database
        Surat::create([
            'nomor_surat' => $request->nomor_surat,
            'judul' => $request->judul,
            'kategori_surat_id' => $request->kategori_surat_id,
            'file_pdf' => $file
        ]);

        return redirect('/')->with('success', 'Data berhasil disimpan');
    }
    public function edit($id)
    {
        $surat = Surat::findOrFail($id);
        $kategoris = KategoriSurat::all();
        return view('surat.edit', compact('surat', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);

        $request->validate([
            'nomor_surat' => 'required|string',
            'judul' => 'required|string',
            'kategori_surat_id' => 'required|exists:kategori_surats,id',
            'file_pdf' => 'nullable|mimes:pdf|max:2048',
        ]);

        // Update data
        $surat->nomor_surat = $request->nomor_surat;
        $surat->judul = $request->judul;
        $surat->kategori_surat_id = $request->kategori_surat_id;

        // Jika ada file baru diupload
        if ($request->hasFile('file_pdf')) {
            // Hapus file lama
            if ($surat->file_pdf && \Storage::disk('public')->exists($surat->file_pdf)) {
                \Storage::disk('public')->delete($surat->file_pdf);
            }

            $file = $request->file('file_pdf')->store('pdfs', 'public');
            $surat->file_pdf = $file;
        }

        $surat->save();

        return redirect()->route('surat.show', $surat->id)->with('success', 'Surat berhasil diperbarui!');
    }

    public function show($id)
    {
        $surat = Surat::with('kategori')->findOrFail($id);
        return view('surat.show', compact('surat'));
    }

    public function download($id)
    {
        $surat = Surat::findOrFail($id);
        $file = storage_path('app/public/' . $surat->file_pdf);

        if (!file_exists($file)) {
            return redirect()->back()->with('error', 'File tidak ditemukan!');
        }

        return response()->download($file, $surat->judul . '.pdf');
    }

    public function destroy(Surat $surat)
    {
        // hapus file
        Storage::disk('public')->delete($surat->file_pdf);

        // hapus data
        $surat->delete();

        return redirect('/')->with('success', 'Data berhasil dihapus');
    }
}
