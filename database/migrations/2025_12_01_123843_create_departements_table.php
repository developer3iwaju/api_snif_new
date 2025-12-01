<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('departements', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 191)->unique();  // Limite fixée
            $table->string('name'); // nom
            $table->string('capital'); // chef_lieu
            $table->integer('population');
            $table->float('area'); // superficie
            $table->dateTime('created_at_custom'); // date_creation
            $table->dateTime('last_connection')->nullable(); // date_derniere_connexion
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departements');
    }
};
