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
        Schema::create('hardware', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('departemen_id');
            $table->foreign('departemen_id')->references('id')->on('departemen')->onDelete('cascade');

            $table->string('ip_address');
            $table->string('nama_pc')->nullable();
            $table->string('memori')->nullable();
            $table->string('model')->nullable();
            $table->string('merk')->nullable();
            $table->enum('kondisi', ['ok', 'rusak'])->default('ok');
            $table->string('tipe_monitor')->nullable();
            $table->enum('jenis', ['pc', 'laptop', 'server', 'printer']);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hardware');
    }
};
