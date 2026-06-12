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
        Schema::create('detail_rule', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_rule');
            $table->string('id_gejala');

            $table->foreign('id_rule')
                ->references('id_rule')
                ->on('rule')
                ->onDelete('cascade');

            $table->foreign('id_gejala')
                ->references('id_gejala')
                ->on('gejala')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_rules');
    }
};
