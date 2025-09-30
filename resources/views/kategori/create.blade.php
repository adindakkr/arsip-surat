@extends('layouts.app')

@section('content')
    <div
        style="max-width: 700px; margin: 30px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; color:#333; text-align:center;">Tambah Kategori Surat</h2>
        <p style="text-align:center; color:#666; margin-bottom:25px; font-size:14px;">
            Silakan lengkapi form berikut untuk menambahkan kategori baru
        </p>

        <form action="{{ route('kategori.store') }}" method="POST" style="display:flex; flex-direction:column; gap:20px;">
            @csrf

            {{-- ID Kategori (otomatis, hanya tampil, tidak bisa diinput) --}}
            <div>
                <label for="id" style="display:block; font-weight:600; margin-bottom:6px;">ID Kategori</label>
                <input type="text" id="id" value="(otomatis)" readonly
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; background:#f8f9fa; color:#555; cursor:not-allowed;">
            </div>

            {{-- Nama Kategori --}}
            <div>
                <label for="nama_kategori" style="display:block; font-weight:600; margin-bottom:6px;">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori') }}"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;" required>
                @error('nama_kategori')
                    <p style="color:red; font-size:14px; margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:10px;">
                <a href="{{ route('kategori.index') }}"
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