<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courrier_id')->constrained('courriers')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('affecte_par')->constrained('users')->onDelete('cascade');
            $table->text('instructions')->nullable();
            $table->date('date_affectation');
            $table->date('date_limite')->nullable();
            $table->enum('statut', ['en attente', 'en cours', 'terminé'])->default('en attente');
            $table->text('commentaire')->nullable();
            $table->timestamp('date_debut_traitement')->nullable();
            $table->timestamp('date_fin_traitement')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};