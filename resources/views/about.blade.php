@extends('layouts.app')

@section('content')
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        <h1 style="margin-bottom: 20px; font-size: 24px; color: #333;">About</h1>

        <div style="display: flex; align-items: center; gap: 20px;">
            <!-- Foto -->
            <div>
                <img src="{{ asset('images/foto.jpg') }}" alt="Foto Saya"
                    style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px; border: 2px solid #ddd;">
            </div>

            <!-- Keterangan -->
            <div>
                <h2 style="font-size: 20px; margin-bottom: 10px; color: #555;">Aplikasi ini dibuat oleh:</h2>
                <table style="font-size: 16px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 4px 20px 4px 0;"><strong>Nama</strong></td>
                        <td style="padding: 4px 0;">: Adinda Kurnia Rifanti</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px 4px 0;"><strong>Prodi</strong></td>
                        <td style="padding: 4px 0;">: D-IV Teknik Informatika</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px 4px 0;"><strong>NIM</strong></td>
                        <td style="padding: 4px 0;">: 2141720100</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px 4px 0;"><strong>Tanggal</strong></td>
                        <td style="padding: 4px 0;">: 28 September 2025</td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
@endsection