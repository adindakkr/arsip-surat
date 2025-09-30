@extends('layouts.app')

@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <h2 style="margin-bottom: 10px; color:#333;">📂 Detail Arsip Surat</h2>
        <p style="margin-bottom: 20px; color:#666; font-size:14px;">
            Arsip Surat >> <strong>Lihat Data</strong>
        </p>

        {{-- Detail Surat --}}
        <table style="width:100%; border-collapse: collapse; margin-bottom:20px;">
            <tr>
                <th style="text-align:left; padding:8px; border:1px solid #ddd;">Nomor Surat</th>
                <td style="padding:8px; border:1px solid #ddd;">{{ $surat->nomor_surat }}</td>
            </tr>
            <tr>
                <th style="text-align:left; padding:8px; border:1px solid #ddd;">Kategori</th>
                <td style="padding:8px; border:1px solid #ddd;">{{ $surat->kategori->nama_kategori }}</td>
            </tr>
            <tr>
                <th style="text-align:left; padding:8px; border:1px solid #ddd;">Judul</th>
                <td style="padding:8px; border:1px solid #ddd;">{{ $surat->judul }}</td>
            </tr>
            <tr>
                <th style="text-align:left; padding:8px; border:1px solid #ddd;">Waktu Unggah</th>
                <td style="padding:8px; border:1px solid #ddd;">{{ $surat->created_at->format('d M Y - H:i') }}</td>
            </tr>
        </table>

        {{-- Preview PDF --}}
        <h3 style="margin-bottom: 10px; color:#333;">📄 File Surat</h3>
        <iframe src="{{ asset('storage/' . $surat->file_pdf) }}" width="100%" height="600px"
            style="border:1px solid #ccc; border-radius:5px;"></iframe>

        {{-- Aksi --}}
        <div style="margin-top:20px; display:flex; gap:10px;">
            <a href="{{ url('/') }}"
                style="padding:10px 20px; background:#6c757d; color:white; text-decoration:none; border-radius:5px;">
                ⬅ Kembali
            </a>
            <a href="{{ route('surat.download', $surat->id) }}"
                style="padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:5px;">
                ⬇ Unduh
            </a>
            <a href="{{ route('surat.edit', $surat->id) }}"
                style="padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">
                ✏ Edit / Ganti File
            </a>
        </div>
    </div>
@endsection