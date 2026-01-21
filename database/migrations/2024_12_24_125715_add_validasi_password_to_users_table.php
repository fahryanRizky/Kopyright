<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValidasiPasswordToUsersTable extends Migration
{
    /**
     * Tambahkan kolom validasiPassword ke tabel users.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('validasiPassword')->after('password'); // Menambahkan kolom validasiPassword
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('validasiPassword'); // Menghapus kolom validasiPassword
        });
    }
}
