<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('communes', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 191)->unique();
            $table->string('name'); // nom
            $table->foreignId('departement_id')->constrained('departements')->onDelete('cascade');
            $table->integer('population');
            $table->float('latitude')->nullable();
            $table->float('longitude')->nullable();
            $table->dateTime('created_at_custom'); // date_creation
            $table->dateTime('last_connection')->nullable(); // date_derniere_connexion
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communes');
    }
};
