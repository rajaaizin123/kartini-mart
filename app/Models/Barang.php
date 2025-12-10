<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'kode_barang',
        'nama',
        'kategori',
        'harga_beli',
        'harga_jual',
        'satuan',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function stok()
    {
        return $this->hasOne(Stok::class, 'barang_id');
    }

    public function totalStok()
    {
        return $this->stok()->sum('jumlah_stok');
    }

}
