@extends('layouts.app')

@section('content')
    <div
        style="max-width: 700px; margin: 30px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color:#333; text-align:center;">Tambah Arsip Surat</h2>
        <p style="text-align:center; color:#666; margin-bottom:25px; font-size:14px;">
            Silakan lengkapi form berikut untuk menambahkan data surat baru
        </p>

        <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data"
            style="display:flex; flex-direction:column; gap:20px;">
            @csrf

            {{-- Nomor Surat --}}
            <div>
                <label for="nomor_surat" style="display:block; font-weight:600; margin-bottom:6px;">Nomor Surat</label>
                <input type="text" name="nomor_surat" id="nomor_surat" value="{{ old('nomor_surat') }}"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
            </div>

            {{-- Judul --}}
            <div>
                <label for="judul" style="display:block; font-weight:600; margin-bottom:6px;">Judul Surat</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
            </div>

            {{-- Kategori --}}
            <div>
                <label for="kategori_surat_id" style="display:block; font-weight:600; margin-bottom:6px;">Kategori
                    Surat</label>
                <select name="kategori_surat_id" id="kategori_surat_id"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_surat_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- File PDF --}}
            <div>
                <label for="file_pdf" style="display:block; font-weight:600; margin-bottom:6px;">Upload File (PDF)</label>
                <input type="file" name="file_pdf" id="file_pdf" accept=".pdf"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
            </div>

            {{-- Tombol Aksi --}}
            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:10px;">
                <a href="{{ url('/') }}"
                    style="padding:10px 20px; background:#6c757d; color:white; text-decoration:none; border-radius:6px; transition:0.2s;">
                    Kembali
                </a>
                <button type="submit"
                    style="padding:10px 20px; background:#28a745; color:white; border:none; border-radius:6px; cursor:pointer; transition:0.2s;">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection