<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengadaan extends Model
{
    use HasFactory;

    protected $table = 'pengadaan';

    protected $fillable = [
        'no_pengadaan',
        'tanggal',
        'admin_id',
        'supplier_id',
        'total',
        'status',
        'tgl_validasi',
        'validator_id',
        'alasan_tolak',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'tgl_validasi' => 'datetime',
        'total' => 'decimal:2',
    ];

    /**
     * Relationship: Admin who created this procurement
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Relationship: Supplier for this procurement
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Relationship: Owner/validator who validated this procurement
     */
    public function validator()
    {
        return $this->belongsTo(User::class, 'validator_id');
    }

    /**
     * Relationship: Detail items in this procurement
     */
    public function details()
    {
        return $this->hasMany(DetailPengadaan::class, 'pengadaan_id');
    }

    /**
     * Approve procurement request (by supplier or owner)
     */
    public function approve(User $validator): void
    {
        if ($this->status === 'MENUNGGU_SUPPLIER') {
            $this->status = 'MENUNGGU_OWNER';
        } elseif ($this->status === 'MENUNGGU_OWNER') {
            $this->status = 'DISETUJUI';
            $this->tgl_validasi = now();
            $this->validator_id = $validator->id;
            
            // Update stock levels when owner approves
            foreach ($this->details as $detail) {
                $stok = Stok::firstOrCreate(
                    ['barang_id' => $detail->barang_id],
                    ['jumlah_stok' => 0, 'lokasi' => 'Gudang']
                );
                $stok->jumlah_stok += $detail->qty;
                $stok->save();
            }
        }
        
        $this->save();
    }

    /**
     * Reject procurement request with reason
     */
    public function reject(User $validator, string $reason): void
    {
        if ($this->status === 'MENUNGGU_SUPPLIER') {
            $this->status = 'DITOLAK_SUPPLIER';
        } elseif ($this->status === 'MENUNGGU_OWNER') {
            $this->status = 'DITOLAK_OWNER';
            $this->validator_id = $validator->id;
        }
        
        $this->alasan_tolak = $reason;
        $this->tgl_validasi = now();
        $this->save();
    }
}
