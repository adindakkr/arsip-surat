<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    // nama tabel (opsional, kalau pakai nama default "surats" bisa dihapus)
    protected $table = 'surats';

    // field yang boleh diisi mass-assignment
    protected $fillable = [
        'nomor_surat',
        'judul',
        'kategori_surat_id',
        'file_pdf',
    ];


    // relasi ke model kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriSurat::class, 'kategori_surat_id');
    }
}
