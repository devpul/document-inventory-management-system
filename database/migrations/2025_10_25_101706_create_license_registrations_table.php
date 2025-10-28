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
        Schema::create('license_registration', function (Blueprint $table) {
            $table->id();

            // foreign key 1
            $table->unsignedBigInteger('software_id');
            $table->foreign('software_id')->references('id')->on('softwares')->onDelete('cascade');

            $table->text('license_key');
            $table->tinyInteger('qty_purchased');
            $table->tinyInteger('qty_assigned');
            $table->date('start_date');
            $table->date('expire_date');
            $table->integer('cost');
            $table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('license_registration');
    }
};
