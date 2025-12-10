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
        Schema::create('pengadaan', function (Blueprint $table) {
            $table->id();    

            $table->string('no_pengadaan', 50)->unique();
            $table->dateTime('tanggal');

            $table->foreignId('admin_id')
                  ->constrained('users')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignId('supplier_id')
                  ->constrained('supplier')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->decimal('total', 15, 2)->default(0);

            $table->dateTime('tgl_validasi')->nullable();

            $table->foreignId('validator_id')
                  ->nullable()
                  ->constrained('users')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengadaan');
    }
};
