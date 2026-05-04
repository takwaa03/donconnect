<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('dons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('titre');
            $table->text('description');
            $table->string('categorie');
            $table->enum('etat_objet', ['neuf','bon_etat','acceptable'])->default('bon_etat');
            $table->enum('statut', ['en_attente','valide','rejete','reserve','donne'])->default('en_attente');
            $table->string('image')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('ville')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('dons'); }
};
