<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('establecimientos', function (Blueprint $table) {
            $table->dropForeign(['userId']);
            $table->dropUnique('establecimientos_user_id_unique');
        });
        Schema::table('cartas', function (Blueprint $table) {
            $table->dropForeign(['establecimientoId']);
        });
        Schema::table('secciones', function (Blueprint $table) {
            $table->dropForeign(['cartaId']);
        });
        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign(['seccionId']);
            $table->dropUnique(['imagen']);
        });

        Schema::rename('establecimientos', 'establishments');
        Schema::rename('cartas', 'menus');
        Schema::rename('secciones', 'sections');
        Schema::rename('productos', 'products');

        Schema::table('establishments', function (Blueprint $table) {
            $table->renameColumn('nombre', 'name');
            $table->renameColumn('cif', 'tax_id');
            $table->renameColumn('direccion', 'address');
            $table->renameColumn('provincia', 'province_id');
            $table->renameColumn('municipio', 'municipality_id');
            $table->renameColumn('latitud', 'latitude');
            $table->renameColumn('longitud', 'longitude');
            $table->renameColumn('telefono', 'phone');
            $table->renameColumn('userId', 'user_id');
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->renameColumn('establecimientoId', 'establishment_id');
            $table->renameColumn('nombre', 'name');
            $table->renameColumn('icono', 'icon');
            $table->renameColumn('activado', 'is_active');
            $table->renameColumn('menu', 'is_menu');
            $table->renameColumn('precioMenu', 'menu_price');
            $table->renameColumn('PDF', 'is_pdf');
            $table->renameColumn('URLPDF', 'pdf_url');
            $table->renameColumn('topNotes', 'top_notes');
            $table->renameColumn('bottomNotes', 'bottom_notes');
            $table->renameColumn('plantilla', 'template');
        });
        Schema::table('sections', function (Blueprint $table) {
            $table->renameColumn('cartaId', 'menu_id');
            $table->renameColumn('nombre', 'name');
            $table->renameColumn('activado', 'is_active');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('seccionId', 'section_id');
            $table->renameColumn('imagen', 'image');
            $table->renameColumn('titulo', 'title');
            $table->renameColumn('descripcion', 'description');
            $table->renameColumn('precio', 'price');
            $table->renameColumn('altramuz', 'lupin');
            $table->renameColumn('apio', 'celery');
            $table->renameColumn('cacahuetes', 'peanuts');
            $table->renameColumn('cereales', 'cereals');
            $table->renameColumn('crustaceo', 'crustaceans');
            $table->renameColumn('frutosSecos', 'tree_nuts');
            $table->renameColumn('huevos', 'eggs');
            $table->renameColumn('lacteos', 'dairy');
            $table->renameColumn('moluscos', 'molluscs');
            $table->renameColumn('mostaza', 'mustard');
            $table->renameColumn('sesamo', 'sesame');
            $table->renameColumn('soja', 'soy');
            $table->renameColumn('sulfitos', 'sulphites');
            $table->renameColumn('pescado', 'fish');
            $table->renameColumn('activado', 'is_active');
            $table->renameColumn('agotado', 'is_sold_out');
        });

        Schema::table('establishments', function (Blueprint $table) {
            $table->unique('user_id', 'establishments_user_id_unique');
            $table->foreign('user_id')->references('id')->on('users');
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->foreign('establishment_id')->references('id')->on('establishments');
        });
        Schema::table('sections', function (Blueprint $table) {
            $table->foreign('menu_id')->references('id')->on('menus');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->unique('image');
            $table->foreign('section_id')->references('id')->on('sections');
        });
    }

    public function down(): void
    {
        Schema::table('establishments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique('establishments_user_id_unique');
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign(['establishment_id']);
        });
        Schema::table('sections', function (Blueprint $table) {
            $table->dropForeign(['menu_id']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['section_id']);
            $table->dropUnique(['image']);
        });

        Schema::table('establishments', function (Blueprint $table) {
            $table->renameColumn('name', 'nombre');
            $table->renameColumn('tax_id', 'cif');
            $table->renameColumn('address', 'direccion');
            $table->renameColumn('province_id', 'provincia');
            $table->renameColumn('municipality_id', 'municipio');
            $table->renameColumn('latitude', 'latitud');
            $table->renameColumn('longitude', 'longitud');
            $table->renameColumn('phone', 'telefono');
            $table->renameColumn('user_id', 'userId');
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->renameColumn('establishment_id', 'establecimientoId');
            $table->renameColumn('name', 'nombre');
            $table->renameColumn('icon', 'icono');
            $table->renameColumn('is_active', 'activado');
            $table->renameColumn('is_menu', 'menu');
            $table->renameColumn('menu_price', 'precioMenu');
            $table->renameColumn('is_pdf', 'PDF');
            $table->renameColumn('pdf_url', 'URLPDF');
            $table->renameColumn('top_notes', 'topNotes');
            $table->renameColumn('bottom_notes', 'bottomNotes');
            $table->renameColumn('template', 'plantilla');
        });
        Schema::table('sections', function (Blueprint $table) {
            $table->renameColumn('menu_id', 'cartaId');
            $table->renameColumn('name', 'nombre');
            $table->renameColumn('is_active', 'activado');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('section_id', 'seccionId');
            $table->renameColumn('image', 'imagen');
            $table->renameColumn('title', 'titulo');
            $table->renameColumn('description', 'descripcion');
            $table->renameColumn('price', 'precio');
            $table->renameColumn('lupin', 'altramuz');
            $table->renameColumn('celery', 'apio');
            $table->renameColumn('peanuts', 'cacahuetes');
            $table->renameColumn('cereals', 'cereales');
            $table->renameColumn('crustaceans', 'crustaceo');
            $table->renameColumn('tree_nuts', 'frutosSecos');
            $table->renameColumn('eggs', 'huevos');
            $table->renameColumn('dairy', 'lacteos');
            $table->renameColumn('molluscs', 'moluscos');
            $table->renameColumn('mustard', 'mostaza');
            $table->renameColumn('sesame', 'sesamo');
            $table->renameColumn('soy', 'soja');
            $table->renameColumn('sulphites', 'sulfitos');
            $table->renameColumn('fish', 'pescado');
            $table->renameColumn('is_active', 'activado');
            $table->renameColumn('is_sold_out', 'agotado');
        });

        Schema::rename('products', 'productos');
        Schema::rename('sections', 'secciones');
        Schema::rename('menus', 'cartas');
        Schema::rename('establishments', 'establecimientos');

        Schema::table('establecimientos', function (Blueprint $table) {
            $table->unique('userId', 'establecimientos_user_id_unique');
            $table->foreign('userId')->references('id')->on('users');
        });
        Schema::table('cartas', function (Blueprint $table) {
            $table->foreign('establecimientoId')->references('id')->on('establecimientos');
        });
        Schema::table('secciones', function (Blueprint $table) {
            $table->foreign('cartaId')->references('id')->on('cartas');
        });
        Schema::table('productos', function (Blueprint $table) {
            $table->unique('imagen');
            $table->foreign('seccionId')->references('id')->on('secciones');
        });
    }
};
