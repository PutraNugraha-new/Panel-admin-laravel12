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
        Schema::create('departements', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama bidang/dinas');
            $table->string('code', 10)->unique()->comment('Kode bidang');
            $table->unsignedBigInteger('head_user_id')->nullable()->comment('ID kepala bidang');
            $table->text('description')->nullable()->comment('Deskripsi bidang');
            $table->boolean('is_active')->default(true)->comment('Status aktif');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('head_user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departements');
    }
};
