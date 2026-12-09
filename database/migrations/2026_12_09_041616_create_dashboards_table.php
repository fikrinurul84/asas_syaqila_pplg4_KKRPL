<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboards', function (Blueprint $table) {
            $table->id();

            $table->string('judul')->nullable();
            $table->text('deskripsi')->nullable();

            $table->string('judul_pembelajaran')->nullable();
            $table->text('isi_pembelajaran')->nullable();

            $table->string('judul_tujuan')->nullable();
            $table->text('isi_tujuan')->nullable();

            $table->string('judul_kompetensi')->nullable();
            $table->text('isi_kompetensi')->nullable();

            $table->string('judul_karier')->nullable();
            $table->text('isi_karier')->nullable();

            $table->string('judul_alasan')->nullable();
            $table->text('isi_alasan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboards');
    }
};
