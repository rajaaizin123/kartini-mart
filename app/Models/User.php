<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'company_name',
        'phone',
        'address',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is an Admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a Kasir (Cashier)
     */
    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    /**
     * Check if user is an Owner
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * Check if user is a Supplier
     */
    public function isSupplier(): bool
    {
        return $this->role === 'supplier';
    }

    /**
     * Relationship: Pengadaan created by this admin
     */
    public function pengadaanCreated()
    {
        return $this->hasMany(\App\Models\Pengadaan::class, 'admin_id');
    }

    /**
     * Relationship: Pengadaan validated by this owner
     */
    public function pengadaanValidated()
    {
        return $this->hasMany(\App\Models\Pengadaan::class, 'validator_id');
    }

    /**
     * Relationship: Penjualan processed by this kasir
     */
    public function penjualan()
    {
        return $this->hasMany(\App\Models\Penjualan::class, 'kasir_id');
    }

    /**
     * Relationship: Supplier profile (if user is supplier)
     */
    public function supplier()
    {
        return $this->hasOne(\App\Models\Supplier::class, 'user_id');
    }
}
