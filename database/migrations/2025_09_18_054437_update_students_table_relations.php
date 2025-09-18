<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('students', function (Blueprint $table) {
            // Hapus kolom lama jika ada
            if (Schema::hasColumn('students', 'kelas')) {
                $table->dropColumn('kelas');
            }
            if (Schema::hasColumn('students', 'kelompok')) {
                $table->dropColumn('kelompok');
            }
            if (Schema::hasColumn('students', 'guru')) {
                $table->dropColumn('guru');
            }

            // Tambahkan kelas_id kalau belum ada
            if (!Schema::hasColumn('students', 'kelas_id')) {
                $table->foreignId('kelas_id')->nullable()->constrained('classes')->after('nama_siswa');
            }

            // Tambahkan group_id kalau belum ada
            if (!Schema::hasColumn('students', 'group_id')) {
                $table->foreignId('group_id')->nullable()->constrained('groups')->after('kelas_id');
            }

            // teacher_id sudah ada → kita pastikan foreign keynya benar
            if (Schema::hasColumn('students', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->change();
                $table->foreign('teacher_id')->references('id')->on('teachers')->nullOnDelete();
            }
        });
    }

    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'group_id')) {
                $table->dropForeign(['group_id']);
                $table->dropColumn('group_id');
            }
        });

        Schema::dropIfExists('groups');
    }
};
