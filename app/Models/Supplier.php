<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';

    protected $fillable = [
        'kode_supplier',
        'nama',
        'alamat',
        'telepon',
        'email',
        'kontak_person',
    ];

    /**
     * Relationship: Pengadaan requests for this supplier
     */
    public function pengadaan()
    {
        return $this->hasMany(Pengadaan::class, 'supplier_id');
    }

    /**
     * Relationship: User account for authentication (if supplier has login)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
