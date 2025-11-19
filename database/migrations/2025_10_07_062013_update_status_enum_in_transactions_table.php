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
    DB::statement("
        ALTER TABLE transactions 
        MODIFY status ENUM(
            'pending','approved','rejected',
            'proses_sewa','menunggu_pengembalian',
            'pengembalian_diterima','terkena_denda','selesai'
        ) NOT NULL DEFAULT 'pending'
    ");
}

public function down()
{
    DB::statement("
        ALTER TABLE transactions 
        MODIFY status ENUM(
            'pending','approved','rejected',
            'proses_sewa','menunggu_pengembalian',
            'pengembalian_diterima','terkena_denda'
        ) NOT NULL DEFAULT 'pending'
    ");
}

};
