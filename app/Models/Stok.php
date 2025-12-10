<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $table = 'stok';
    protected $primaryKey = 'id';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'barang_id',
        'jumlah_stok',
        'lokasi',
    ];

    protected $casts = [
        'jumlah_stok' => 'integer',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

      /**
     * Check if stock is low (below threshold)
     */
    public function isLowStock(int $threshold = 10): bool
    {
        return $this->jumlah_stok < $threshold;
    }
}
