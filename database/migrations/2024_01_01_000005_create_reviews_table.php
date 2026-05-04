<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('don_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // reviewer
            $table->foreignId('reviewed_user_id')->constrained('users')->onDelete('cascade'); // donateur évalué
            $table->tinyInteger('rating')->unsigned(); // 1-5
            $table->text('commentaire')->nullable();
            $table->boolean('is_visible')->default(true); // admin peut masquer
            $table->timestamps();
        });

        // Ajouter colonne anonyme sur dons
        Schema::table('dons', function (Blueprint $table) {
            $table->boolean('is_anonymous')->default(false)->after('ville');
        });
    }

    public function down(): void {
        Schema::dropIfExists('reviews');
        Schema::table('dons', function (Blueprint $table) {
            $table->dropColumn('is_anonymous');
        });
    }
};
