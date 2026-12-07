<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kolam_renang_tasa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori');
            $table->text('deskripsi');
            $table->integer('harga')->default(0);
            $table->string('foto')->nullable();
            $table->string('jam_operasional')->default('07:00 - 17:30');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kolam_renang_tasa');
    }
};