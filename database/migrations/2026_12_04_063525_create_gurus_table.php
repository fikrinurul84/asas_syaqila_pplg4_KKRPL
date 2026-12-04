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
    Schema::create('gurus', function (Blueprint $table) {
        $table->id('id_guru');
        $table->string('nip', 20);
        $table->string('nama_guru', 100);

        $table->unsignedBigInteger('id_mapel');

        $table->string('no_telepon', 20);
        $table->text('alamat');

        $table->foreign('id_mapel')
              ->references('id_mapel')
              ->on('mapels');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};
