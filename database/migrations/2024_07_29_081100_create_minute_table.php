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
        Schema::create('minute', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('topik');
            $table->string('jam');
            $table->string('lokasi');
            $table->string('pemimpin');
            $table->string('peserta');
            $table->string('pembuka');
            $table->string('pembicara');
            $table->string('points')->nullable();
            $table->string('penanggungjawab');
            $table->string('nip_penanggungjawab');
            $table->string('pembuat');
            $table->string('nip_pembuat');
            $table->string('foto1');
            $table->string('foto2');
            $table->string('foto3');
            $table->string('foto4');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('minute');
        // Schema::table('minute', function (Blueprint $table) {
        //     // Revert changes if needed
        //     $table->json('dokumentasi')->nullable(false)->change();
        // });
    }
};
