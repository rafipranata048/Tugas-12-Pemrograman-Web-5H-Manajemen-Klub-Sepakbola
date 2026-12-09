
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemain', function (Blueprint $table) {
            $table->id('id_pemain');
            $table->unsignedBigInteger('id_klub');
            $table->string('nama_pemain');
            $table->string('posisi');
            $table->string('kewarganegaraan');
            $table->integer('nomor_punggung');
            $table->timestamps();

            $table->foreign('id_klub')
                  ->references('id_klub')
                  ->on('klubs')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemain');
    }
};
