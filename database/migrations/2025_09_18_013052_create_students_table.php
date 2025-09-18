<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('no_induk')->unique();
            $table->string('nama_siswa');
            $table->string('kelas');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('kelompok')->nullable();
            $table->string('guru')->nullable();
            $table->string('tempat')->nullable();
            $table->string('wali_kelas')->nullable(); // field baru
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
