<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');

            // PSTS
            $table->string('hal')->nullable();
            $table->string('psts_tahsin')->nullable();
            $table->string('psts_tahfizh')->nullable();
            $table->string('psts_hafalan')->nullable();
            $table->string('psts_tasmi')->nullable();
            $table->string('psts_matan')->nullable();

            // PSAS
            $table->string('psas_tahsin')->nullable();
            $table->string('psas_tahfizh')->nullable();
            $table->string('psas_hafalan')->nullable();
            $table->string('psas_tasmi')->nullable();
            $table->string('psas_matan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
