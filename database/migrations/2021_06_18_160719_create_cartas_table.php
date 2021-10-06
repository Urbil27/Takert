<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cartas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('establecimientoId');
            $table->foreign('establecimientoId')->references('id')->on('establecimientos');
            $table->string('nombre');
            $table->integer('icono');
            $table->boolean('activado')->default(true);
            $table->boolean('menu')->default(false);
            $table->double('precioMenu')->nullable();
            $table->boolean('PDF')->default(false);
            $table->string('URLPDF')->nullable();
            $table->string('topNotes')->nullable();
            $table->string('bottomNotes')->nullable();
            $table->string('plantilla')->default('default');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cartas');
    }
}
