<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('transactions', function (Blueprint $table) {
        $table->date('tgl_pengembalian')->nullable()->after('tgl_mulai');
        $table->enum('kondisi_barang', ['baik', 'rusak_ringan', 'rusak_berat'])->nullable()->after('tgl_pengembalian');
        $table->text('catatan_pengembalian')->nullable()->after('kondisi_barang');
    });
}

public function down()
{
    Schema::table('transactions', function (Blueprint $table) {
        $table->dropColumn(['tgl_pengembalian', 'kondisi_barang', 'catatan_pengembalian']);
    });
}

};
