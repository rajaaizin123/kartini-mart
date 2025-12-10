<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'jenis',
        'periode_awal',
        'periode_akhir',
        'total_penjualan',
        'file_path',
        'generated_at',
        'generated_by',
    ];

    protected $casts = [
        'periode_awal' => 'date',
        'periode_akhir' => 'date',
        'total_penjualan' => 'decimal:2',
        'generated_at' => 'datetime',
    ];

    /**
     * Relationship: User who generated this report
     */
    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /**
     * Generate daily report for a specific date
     */
    public static function generateDaily(Carbon $date): self
    {
        $totalPenjualan = Penjualan::whereDate('tanggal', $date)
            ->where('status', 'SELESAI')
            ->sum('total');

        return self::create([
            'jenis' => 'HARIAN',
            'periode_awal' => $date,
            'periode_akhir' => $date,
            'total_penjualan' => $totalPenjualan,
            'file_path' => '',
            'generated_at' => now(),
            'generated_by' => auth()->id(),
        ]);
    }

    /**
     * Generate monthly report for a specific year and month
     */
    public static function generateMonthly(int $year, int $month): self
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        $totalPenjualan = Penjualan::whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'SELESAI')
            ->sum('total');

        return self::create([
            'jenis' => 'BULANAN',
            'periode_awal' => $startDate,
            'periode_akhir' => $endDate,
            'total_penjualan' => $totalPenjualan,
            'file_path' => '',
            'generated_at' => now(),
            'generated_by' => auth()->id(),
        ]);
    }
}
