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
        Schema::create('hardware_spec', function (Blueprint $table) {
            $table->id();

            // foreign key 1
            $table->unsignedBigInteger('hardware_id');
            $table->foreign('hardware_id')->references('id')->on('hardware')->onDelete('cascade');
            
            $table->string('cpu');
            $table->string('memory');
            $table->string( 'storage');
            $table->string('os_version');
            $table->string('gpu');
            $table->string('ip_address');
            $table->text('mac_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hardware_spec');
    }
};
