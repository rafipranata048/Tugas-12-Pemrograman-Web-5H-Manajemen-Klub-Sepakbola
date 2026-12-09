
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('klubs', function (Blueprint $table) {
            $table->id('id_klub');
            $table->string('nama_klub');
            $table->string('kota');
            $table->string('stadion');
            $table->year('tahun_berdiri');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('klubs');
    }
};
