<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recruited_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('posisi');
            $table->string('departemen')->nullable();
            $table->date('tanggal_direkrut');
            $table->string('status')->default('Direkrut');
            $table->string('foto')->nullable(); // path foto di storage/app/public/candidates
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recruited_candidates');
    }
};