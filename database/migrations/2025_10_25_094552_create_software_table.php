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
        Schema::create('softwares', function (Blueprint $table) {
            $table->id();

            // foreign key 1
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // foreign key 2
            $table->unsignedBigInteger('departemen_id');
            $table->foreign('departemen_id')->references('id')->on('departemen')->onDelete('cascade');

            $table->string('software_name');
            $table->string('vendor_name');
            $table->string('category');
            $table->enum('license_type', ['perpetual', 'subscription']);
            $table->string( 'edition');
            $table->string('version');
            $table->enum('platform', ['desktop', 'cloud']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('softwares');
    }
};
