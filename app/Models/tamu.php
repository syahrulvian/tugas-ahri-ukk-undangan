<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';

   protected $fillable = [
    'id_kategori',
    'nama',
    'email',
    'no_telp',
    'jumlah_tamu',
    'barcode',
    'status_datang',
        'created_at',
        'updated_at'
];

    protected $hidden = ['password'];

    /**
     * Relationship dengan kategori_undangan
     */
    public function kategori()
    {
        return $this->belongsTo(\App\Models\KategoriUndangan::class, 'id_kategori', 'id_kategori');
    }


}
