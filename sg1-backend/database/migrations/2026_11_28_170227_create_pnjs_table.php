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
        Schema::create('pnjs', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            // position du pnj sur la planete (en pixels dans le canvas)
            $table->unsignedInteger('x');
            $table->unsignedInteger('y');
            // constrained() trouve tout seul la table planetes grace au nom planete_id
            // cascadeOnDelete : si on supprime une planete, ses pnj sont supprimes aussi
            $table->foreignId('planete_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pnjs');
    }
};
