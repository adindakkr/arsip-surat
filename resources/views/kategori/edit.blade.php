@extends('layouts.app')

@section('content')
    <div
        style="max-width: 600px; margin: 0 auto; background: #f8f9fa; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="margin-bottom: 20px; text-align:center; color:#343a40;">Edit Kategori Surat</h2>

        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 15px;">
                <label for="nama_kategori" style="display:block; font-weight:bold; margin-bottom:5px; color:#495057;">
                    Nama Kategori:
                </label>
                <input type="text" name="nama_kategori" id="nama_kategori"
                    value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                    style="width:100%; padding:10px; border:1px solid #ced4da; border-radius:6px; font-size:14px;">
                @error('nama_kategori')
                    <p style="color:red; font-size:13px; margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display: flex; justify-content: space-between; margin-top: 20px;">
                <button type="submit"
                    style="padding:10px 20px; background:#17a2b8; color:#fff; border:none; border-radius:6px; cursor:pointer; transition:0.3s;">
                    Update
                </button>
                <a href="{{ route('kategori.index') }}"
                    style="padding:10px 20px; background:#6c757d; color:#fff; text-decoration:none; border-radius:6px; transition:0.3s;">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection