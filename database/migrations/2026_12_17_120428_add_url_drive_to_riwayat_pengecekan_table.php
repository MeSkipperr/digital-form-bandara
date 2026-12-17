<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Link to the inspection's files on Google Drive, empty until one is attached.
     */
    public function up(): void
    {
        Schema::table('riwayat_pengecekan', function (Blueprint $table) {
            $table->string('url_drive', 2048)->nullable()->after('catatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_pengecekan', function (Blueprint $table) {
            $table->dropColumn('url_drive');
        });
    }
};
