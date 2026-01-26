<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Courrier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference',
        'type',
        'objet',
        'contenu',
        'expediteur',
        'expediteur_adresse',
        'destinataire',
        'destinataire_adresse',
        'date_courrier',
        'date_reception',
        'date_envoi',
        'priorite',
        'statut',
        'service_destinataire_id',
        'service_emetteur_id',
        'created_by',
        'date_echeance',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_courrier' => 'date',
            'date_reception' => 'date',
            'date_envoi' => 'date',
            'date_echeance' => 'date',
        ];
    }

    /**
     * Service destinataire
     */
    public function serviceDestinataire(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_destinataire_id');
    }

    /**
     * Service émetteur
     */
    public function serviceEmetteur(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_emetteur_id');
    }

    /**
     * Créateur du courrier
     */
    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Pièces jointes
     */
    public function piecesJointes(): HasMany
    {
        return $this->hasMany(PieceJointe::class);
    }

    /**
     * Affectations
     */
    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class);
    }

    /**
     * Historiques
     */
    public function historiques(): HasMany
    {
        return $this->hasMany(Historique::class);
    }

    /**
     * Notifications
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Vérifier si le courrier est urgent
     */
    public function isUrgent(): bool
    {
        return in_array($this->priorite, ['urgente', 'très urgente']);
    }

    /**
     * Vérifier si le courrier est en retard
     */
    public function isEnRetard(): bool
    {
        return $this->date_echeance && 
               $this->date_echeance->isPast() && 
               $this->statut !== 'traité';
    }

    /**
     * Générer une référence unique
     */
    public static function generateReference(): string
    {
        $year = date('Y');
        $lastCourrier = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $number = $lastCourrier ? (int)substr($lastCourrier->reference, -4) + 1 : 1;
        
        return sprintf('CRR-%s-%04d', $year, $number);
    }
}