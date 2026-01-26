<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'courrier_id',
        'type',
        'titre',
        'message',
        'lu',
        'lu_at',
        'priorite',
    ];

    protected function casts(): array
    {
        return [
            'lu' => 'boolean',
            'lu_at' => 'datetime',
        ];
    }

    /**
     * L'utilisateur destinataire
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Le courrier concerné
     */
    public function courrier(): BelongsTo
    {
        return $this->belongsTo(Courrier::class);
    }

    /**
     * Marquer comme lu
     */
    public function markAsRead(): void
    {
        $this->update([
            'lu' => true,
            'lu_at' => now(),
        ]);
    }

    /**
     * Marquer comme non lu
     */
    public function markAsUnread(): void
    {
        $this->update([
            'lu' => false,
            'lu_at' => null,
        ]);
    }

    /**
     * Scope pour les notifications non lues
     */
    public function scopeUnread($query)
    {
        return $query->where('lu', false);
    }

    /**
     * Scope pour les notifications lues
     */
    public function scopeRead($query)
    {
        return $query->where('lu', true);
    }

    /**
     * Scope pour les notifications haute priorité
     */
    public function scopeHighPriority($query)
    {
        return $query->where('priorite', 'haute');
    }

    /**
     * Types de notifications prédéfinis
     */
    public const TYPE_NOUVEAU_COURRIER = 'nouveau_courrier';
    public const TYPE_AFFECTATION = 'affectation';
    public const TYPE_RAPPEL = 'rappel';
    public const TYPE_URGENT = 'urgent';
    public const TYPE_ECHEANCE = 'echeance';
}