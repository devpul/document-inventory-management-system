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
        Schema::table('dokumen', function (Blueprint $table) {
            $table->unsignedBigInteger('departemen_id')->nullable()->default(1)->after('kategori_id');
            $table->foreign('departemen_id')
                ->references('id')
                ->on('departemen')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('dokumen')) {
            Schema::table('dokumen', function (Blueprint $table) {
                if (Schema::hasColumn('dokumen', 'departemen_id')) {
                    // Hapus foreign key dulu (kalau ada)
                    try {
                        $table->dropForeign(['departemen_id']);
                    } catch (\Exception $e) {
                        // biar aman, kalau fk belum ada skip
                    }

                    // Baru hapus kolom
                    $table->dropColumn('departemen_id');
                }
            });
        }
    }
};
