<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seccionId');
            $table->foreign('seccionId')->references('id')->on('secciones');
            $table->string('imagen')->unique()->nullable();
            $table->string('titulo');
            $table->string('descripcion')->nullable();
            $table->double('precio')->nullable();
            $table->boolean('altramuz')->default(false);
            $table->boolean('apio')->default(false);
            $table->boolean('cacahuetes')->default(false);
            $table->boolean('cereales')->default(false);
            $table->boolean('crustaceo')->default(false);
            $table->boolean('frutosSecos')->default(false);
            $table->boolean('huevos')->default(false);
            $table->boolean('lacteos')->default(false);
            $table->boolean('moluscos')->default(false);
            $table->boolean('mostaza')->default(false);
            $table->boolean('sesamo')->default(false);
            $table->boolean('soja')->default(false);
            $table->boolean('sulfitos')->default(false);
            $table->boolean('pescado')->default(false);
            $table->boolean('activado')->default(true);
            $table->boolean('agotado')->default(false);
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
        Schema::dropIfExists('productos');
    }
}
