<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subproductos', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
            $table->string('unidad');
            // $table->integer('p1_id_rubro'); // Nuevo campo para referenciar id_rubro
            // $table->foreign('p1_id_rubro')->references('id_rubro')->on('productos')->onUpdate('cascade')->onDelete('cascade'); // Clave foránea
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subproductos');
    }
};
