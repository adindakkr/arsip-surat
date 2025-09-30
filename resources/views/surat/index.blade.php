@extends('layouts.app')

@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <h1 style="margin-bottom: 5px; color:#333;">Arsip Surat</h1>
        <p style="margin-bottom: 20px; color:#666; font-size:15px;">
            Berikut ini adalah surat-surat yang telah terbit dan diarsipkan.
            Klik <strong>Lihat</strong> pada kolom aksi untuk menampilkan surat.
        </p>

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ url('/') }}" style="margin-bottom: 20px; display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Cari surat..." value="{{ request('search') }}"
                style="flex:1; padding: 8px; border:1px solid #ccc; border-radius:5px;">
            <button type="submit"
                style="padding: 8px 15px; border:none; background:#007bff; color:white; border-radius:5px; cursor:pointer;">
                Cari
            </button>
        </form>

        {{-- Tabel Arsip Surat --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
            <thead>
                <tr style="background:#f8f8f8; text-align:left;">
                    <th style="padding:10px; border:1px solid #ddd;">No Surat</th>
                    <th style="padding:10px; border:1px solid #ddd;">Kategori</th>
                    <th style="padding:10px; border:1px solid #ddd;">Judul</th>
                    <th style="padding:10px; border:1px solid #ddd;">Waktu Pengarsipan</th>
                    <th style="padding:10px; border:1px solid #ddd; width:240px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($surats as $surat)
                    <tr>
                        <td style="padding:10px; border:1px solid #ddd;">{{ $surat->nomor_surat }}</td>
                        <td style="padding:10px; border:1px solid #ddd;">{{ $surat->kategori->nama_kategori }}</td>
                        <td style="padding:10px; border:1px solid #ddd;">{{ $surat->judul }}</td>
                        <td style="padding:10px; border:1px solid #ddd;">{{ $surat->created_at->format('d M Y') }}</td>
                        <td style="padding:10px; border:1px solid #ddd;">
                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                <a href="{{ route('surat.show', $surat->id) }}"
                                    style="padding:6px 14px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">
                                    Lihat
                                </a>

                                <a href="{{ route('surat.download', $surat->id) }}"
                                    style="padding:6px 14px; background:#28a745; color:white; text-decoration:none; border-radius:5px;">
                                    Unduh
                                </a>

                                <form action="{{ route('surat.destroy', $surat->id) }}" method="POST" class="form-hapus"
                                    style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="padding:6px 14px; background:#dc3545; color:white; border:none; border-radius:5px; cursor:pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:10px; border:1px solid #ddd; text-align:center; color:#777;">
                            Tidak ada surat ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Tombol Arsipkan Surat --}}
        <div style="margin-top: 10px;">
            <a href="{{ route('surat.create') }}"
                style="padding: 8px 15px; background:#28a745; color:white; text-decoration:none; border-radius:5px;">
                Arsipkan Surat
            </a>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const forms = document.querySelectorAll('.form-hapus');
            forms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin ingin menghapus?',
                        text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection