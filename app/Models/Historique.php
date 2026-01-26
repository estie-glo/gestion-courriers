<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historique extends Model
{
    use HasFactory;

    protected $fillable = [
        'courrier_id',
        'user_id',
        'action',
        'description',
        'anciennes_valeurs',
        'nouvelles_valeurs',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'anciennes_valeurs' => 'array',
            'nouvelles_valeurs' => 'array',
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
     * L'utilisateur qui a effectué l'action
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Créer un enregistrement d'historique
     */
    public static function log(
        int $courrierId,
        int $userId,
        string $action,
        string $description = null,
        array $anciennes = null,
        array $nouvelles = null
    ): self {
        return self::create([
            'courrier_id' => $courrierId,
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'anciennes_valeurs' => $anciennes,
            'nouvelles_valeurs' => $nouvelles,
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * Actions prédéfinies
     */
    public const ACTION_CREATION = 'Création';
    public const ACTION_MODIFICATION = 'Modification';
    public const ACTION_AFFECTATION = 'Affectation';
    public const ACTION_TRAITEMENT = 'Traitement';
    public const ACTION_ARCHIVAGE = 'Archivage';
    public const ACTION_CONSULTATION = 'Consultation';
    public const ACTION_AJOUT_PIECE = 'Ajout pièce jointe';
}