@extends('layouts.app')

@section('content')
    <div
        style="max-width: 700px; margin: 30px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color:#333; text-align:center;">Edit Arsip Surat</h2>
        <p style="text-align:center; color:#666; margin-bottom:20px; font-size:14px;">
            Silakan perbarui data surat yang diperlukan
        </p>

        <form action="{{ route('surat.update', $surat->id) }}" method="POST" enctype="multipart/form-data"
            style="display: flex; flex-direction: column; gap: 20px;">
            @csrf
            @method('PUT')

            {{-- Nomor Surat --}}
            <div>
                <label for="nomor_surat" style="display:block; font-weight:bold; margin-bottom:5px;">Nomor Surat</label>
                <input type="text" name="nomor_surat" id="nomor_surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
            </div>

            {{-- Judul --}}
            <div>
                <label for="judul" style="display:block; font-weight:bold; margin-bottom:5px;">Judul Surat</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $surat->judul) }}"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
            </div>

            {{-- Kategori --}}
            <div>
                <label for="kategori_surat_id" style="display:block; font-weight:bold; margin-bottom:5px;">Kategori
                    Surat</label>
                <select name="kategori_surat_id" id="kategori_surat_id"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_surat_id', $surat->kategori_surat_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- File PDF --}}
            <div>
                <label for="file_pdf" style="display:block; font-weight:bold; margin-bottom:5px;">Upload File Baru
                    (PDF)</label>
                <input type="file" name="file_pdf" id="file_pdf" accept=".pdf"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                <p style="margin-top:8px; font-size:14px; color:#555;">
                    File lama: <a href="{{ asset('storage/' . $surat->file_pdf) }}" target="_blank"
                        style="color:#007bff; text-decoration:none;">Lihat</a>
                </p>
            </div>

            {{-- Tombol Aksi --}}
            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:10px;">
                <a href="{{ url('/') }}"
                    style="padding:10px 20px; background:#6c757d; color:white; text-decoration:none; border-radius:6px; transition:0.2s;">
                    ⬅ Kembali
                </a>
                <button type="submit"
                    style="padding:10px 20px; background:#007bff; color:white; border:none; border-radius:6px; cursor:pointer; transition:0.2s;">
                    Update
                </button>
            </div>
        </form>
    </div>
@endsection