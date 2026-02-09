<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriUndangan extends Model
{
    protected $table = 'kategori_undangan';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = [
        'qr_code',
        'nama_kategori',
        'nama_mempelai',
        'tanggal_acara',
        'jam_acara',
        'lokasi_acara',
        'ucapan_harapan',
    ];

    /**
     * Relationship dengan tamu
     */
    public function tamu()
    {
        return $this->hasMany(Tamu::class, 'id_kategori', 'id_kategori');
    }
}
