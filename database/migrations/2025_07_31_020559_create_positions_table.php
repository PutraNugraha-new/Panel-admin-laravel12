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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama jabatan');
            $table->string('code', 10)->unique()->nullable()->comment('Kode jabatan');
            $table->integer('level')->default(1)->comment('Level jabatan untuk hierarchy approval');
            $table->decimal('max_trip_budget', 15, 2)->nullable()->comment('Maksimal anggaran perjalanan dinas');
            $table->text('description')->nullable()->comment('Deskripsi jabatan');
            $table->boolean('is_active')->default(true)->comment('Status aktif');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['level', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
