
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pelatih', function (Blueprint $table) {
            $table->id('id_pelatih');
            $table->unsignedBigInteger('id_klub');
            $table->string('nama_pelatih');
            $table->string('jabatan');
            $table->string('kewarganegaraan');
            $table->timestamps();

            $table->foreign('id_klub')
                  ->references('id_klub')
                  ->on('klubs')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelatih');
    }
};
