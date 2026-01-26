<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Affectation extends Model
{
    use HasFactory;

    protected $fillable = [
        'courrier_id',
        'user_id',
        'affecte_par',
        'instructions',
        'date_affectation',
        'date_limite',
        'statut',
        'commentaire',
        'date_debut_traitement',
        'date_fin_traitement',
    ];

    protected function casts(): array
    {
        return [
            'date_affectation' => 'date',
            'date_limite' => 'date',
            'date_debut_traitement' => 'datetime',
            'date_fin_traitement' => 'datetime',
        ];
    }

    /**
     * Le courrier concerné
     */
    public function courrier(): BelongsTo
    {
        return $this->belongsTo(Courrier::class);
    }

    /**
     * L'agent affecté
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Qui a fait l'affectation
     */
    public function affectePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'affecte_par');
    }

    /**
     * Vérifier si l'affectation est en retard
     */
    public function isEnRetard(): bool
    {
        return $this->date_limite && 
               $this->date_limite->isPast() && 
               $this->statut !== 'terminé';
    }

    /**
     * Calculer le temps de traitement
     */
    public function getTempsTraitementAttribute(): ?int
    {
        if ($this->date_debut_traitement && $this->date_fin_traitement) {
            return $this->date_debut_traitement->diffInMinutes($this->date_fin_traitement);
        }
        return null;
    }

    /**
     * Démarrer le traitement
     */
    public function demarrerTraitement(): void
    {
        $this->update([
            'statut' => 'en cours',
            'date_debut_traitement' => now(),
        ]);
    }

    /**
     * Terminer le traitement
     */
    public function terminerTraitement(string $commentaire = null): void
    {
        $this->update([
            'statut' => 'terminé',
            'date_fin_traitement' => now(),
            'commentaire' => $commentaire,
        ]);
    }
}