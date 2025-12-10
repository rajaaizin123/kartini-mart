<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            
             $table->string('jenis', 50);
            $table->date('periode_awal');
            $table->date('periode_akhir');
            $table->decimal('total_penjualan', 15, 2);
            $table->string('file_path', 255);
            $table->timestamp('generated_at')->useCurrent();
            $table->foreignId('generated_by')
                ->constrained('users')
                ->restrictOnDelete();
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
