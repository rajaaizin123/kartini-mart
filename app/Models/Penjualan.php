<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';

    protected $fillable = [
        'no_transaksi',
        'tanggal',
        'kasir_id',
        'total',
        'bayar',
        'kembalian',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    /**
     * Relationship: Kasir who processed this sale
     */
    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    /**
     * Relationship: Detail items in this sale
     */
    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }

    /**
     * Calculate total from detail items
     */
    public function calculateTotal(): float
    {
        return $this->details()->sum('subtotal');
    }

    /**
     * Complete the sale transaction
     */
    public function complete(float $bayar): void
    {
        $this->total = $this->calculateTotal();
        $this->bayar = $bayar;
        $this->kembalian = $bayar - $this->total;
        $this->status = 'SELESAI';
        $this->save();

        // Reduce stock for each item
        foreach ($this->details as $detail) {
            $stok = Stok::where('barang_id', $detail->barang_id)->first();
            if ($stok) {
                $stok->jumlah_stok -= $detail->qty;
                $stok->save();
            }
        }
    }
}
