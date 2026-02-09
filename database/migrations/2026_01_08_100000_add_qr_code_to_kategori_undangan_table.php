<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQrCodeToKategoriUndanganTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('kategori_undangan', function (Blueprint $table) {
            if (!Schema::hasColumn('kategori_undangan', 'qr_code')) {
                $table->string('qr_code')->unique()->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kategori_undangan', function (Blueprint $table) {
            if (Schema::hasColumn('kategori_undangan', 'qr_code')) {
                $table->dropColumn('qr_code');
            }
        });
    }
}
