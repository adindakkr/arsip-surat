<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSurat extends Model
{
    use HasFactory;

    // nama tabel (opsional, default Laravel sudah "kategori_surats")
    protected $table = 'kategori_surats';

    // field yang bisa diisi mass-assignment
    protected $fillable = [
        'nama_kategori',
    ];

    // relasi ke model Surat (satu kategori bisa punya banyak surat)
    public function surats()
    {
        return $this->hasMany(Surat::class, 'kategori_surat_id');
    }
}
