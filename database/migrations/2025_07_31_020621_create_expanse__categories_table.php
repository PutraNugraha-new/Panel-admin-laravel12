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
        Schema::create('expanse__categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama kategori pengeluaran');
            $table->string('code', 20)->unique()->comment('Kode kategori');
            $table->decimal('max_amount', 15, 2)->nullable()->comment('Batas maksimal per kategori');
            $table->decimal('daily_rate', 15, 2)->nullable()->comment('Tarif harian (untuk kategori seperti uang harian)');
            $table->text('description')->nullable()->comment('Deskripsi kategori');
            $table->boolean('requires_receipt')->default(true)->comment('Wajib upload bukti');
            $table->boolean('is_active')->default(true)->comment('Status aktif');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expanse__categories');
    }
};
