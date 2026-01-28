<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courriers', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->enum('type', ['entrant', 'sortant']);
            $table->string('objet');
            $table->text('contenu')->nullable();
            
            $table->string('expediteur')->nullable();
            $table->string('expediteur_adresse')->nullable();
            
            $table->string('destinataire')->nullable();
            $table->string('destinataire_adresse')->nullable();
            
            $table->date('date_courrier');
            $table->date('date_reception')->nullable();
            $table->date('date_envoi')->nullable();
            
            $table->enum('priorite', ['normale', 'urgente', 'très urgente'])->default('normale');
            $table->enum('statut', ['reçu', 'en cours', 'traité', 'archivé'])->default('reçu');
            
            $table->foreignId('service_destinataire_id')->nullable()->constrained('services')->onDelete('set null');
            $table->foreignId('service_emetteur_id')->nullable()->constrained('services')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            
            $table->date('date_echeance')->nullable();
            $table->text('observation')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers');
    }
};



