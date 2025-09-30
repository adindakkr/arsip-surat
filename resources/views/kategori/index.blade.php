@extends('layouts.app')

@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <h1 style="margin-bottom: 5px; color:#333;">Kategori Surat</h1>
        <p style="margin-bottom: 20px; color:#666; font-size:15px;">
            Berikut ini adalah kategori yang bisa digunakan untuk melabeli surat.
            Klik <strong>Tambah</strong> pada kolom aksi untuk menambahkan kategori baru.
        </p>

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ route('kategori.index') }}" style="margin-bottom: 20px; display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Cari kategori..." value="{{ request('search') }}"
                style="flex:1; padding: 8px; border:1px solid #ccc; border-radius:5px;">
            <button type="submit"
                style="padding: 8px 15px; border:none; background:#007bff; color:white; border-radius:5px; cursor:pointer;">
                Cari
            </button>
        </form>

        {{-- Alert sukses --}}
        @if(session('success'))
            <p style="color: green; margin-bottom:15px;">{{ session('success') }}</p>
        @endif

        {{-- Tabel Kategori --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
            <thead>
                <tr style="background:#f8f8f8; text-align:left;">
                    <th style="padding:10px; border:1px solid #ddd; width:60px;">No</th>
                    <th style="padding:10px; border:1px solid #ddd;">Nama Kategori</th>
                    <th style="padding:10px; border:1px solid #ddd; width:200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $i => $kategori)
                    <tr>
                        <td style="padding:10px; border:1px solid #ddd;">{{ $i + 1 }}</td>
                        <td style="padding:10px; border:1px solid #ddd;">{{ $kategori->nama_kategori }}</td>
                        <td style="padding:10px; border:1px solid #ddd;">
                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('kategori.edit', $kategori->id) }}"
                                    style="padding:6px 14px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">
                                    Edit
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" class="form-hapus"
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
                        <td colspan="3" style="padding:10px; border:1px solid #ddd; text-align:center; color:#777;">
                            Tidak ada kategori ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Tombol Tambah Kategori Baru --}}
        <div style="margin-top: 10px;">
            <a href="{{ route('kategori.create') }}"
                style="padding: 8px 15px; background:#28a745; color:white; text-decoration:none; border-radius:5px;">
                Tambah Kategori Baru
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