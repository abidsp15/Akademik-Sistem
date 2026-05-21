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
        Schema::create('pesertas', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('id_ujian');

            $table->string('nis', 20);

            $table->integer('nilai');

            $table->enum('status', ['LULUS', 'TIDAK LULUS']);

            $table->timestamps();

            $table->foreign('id_ujian')
                ->references('id_ujian')
                ->on('ujians')
                ->onDelete('cascade');

            $table->foreign('nis')
                ->references('nis')
                ->on('siswas')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesertas');
    }
};
