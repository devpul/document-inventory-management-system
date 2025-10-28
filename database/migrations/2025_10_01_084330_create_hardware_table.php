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

            $table->enum('device_type', ['laptop', 'pc', 'printer', 'server', 'mouse', 'keyboard']);
            $table->string('brand');   
            $table->string('model');   
            $table->text('serial_number');   
            $table->date('purchase_date');   
            $table->date('waranty_expiry');   
            $table->enum('status', ['active', 'repair', 'spare']);
            $table->enum('condition', ['normal', 'minor issue', 'major issue']);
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
