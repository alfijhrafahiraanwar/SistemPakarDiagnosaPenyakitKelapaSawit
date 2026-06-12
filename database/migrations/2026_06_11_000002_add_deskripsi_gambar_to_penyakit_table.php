<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('penyakit', 'deskripsi')) {
            Schema::table('penyakit', function (Blueprint $table) {
                $table->text('deskripsi')->nullable()->after('nama_penyakit');
            });
        }

        if (!Schema::hasColumn('penyakit', 'gambar')) {
            Schema::table('penyakit', function (Blueprint $table) {
                $table->string('gambar')->nullable()->after('deskripsi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('penyakit', 'gambar')) {
            Schema::table('penyakit', function (Blueprint $table) {
                $table->dropColumn('gambar');
            });
        }

        if (Schema::hasColumn('penyakit', 'deskripsi')) {
            Schema::table('penyakit', function (Blueprint $table) {
                $table->dropColumn('deskripsi');
            });
        }
    }
};
