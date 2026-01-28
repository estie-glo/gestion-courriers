<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PieceJointe extends Model
{
    use HasFactory;
    
    protected $table = 'pieces_jointes';


    protected $fillable = [
        'courrier_id',
        'nom_fichier',
        'nom_original',
        'chemin',
        'type_mime',
        'taille',
        'uploaded_by',
    ];

    /**
     * Le courrier associé
     */
    public function courrier(): BelongsTo
    {
        return $this->belongsTo(Courrier::class);
    }

    /**
     * L'utilisateur qui a uploadé
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Obtenir l'URL du fichier
     */
    public function getUrlAttribute(): string
    {
        return Storage::url($this->chemin);
    }

    /**
     * Formater la taille du fichier
     */
    public function getTailleFormatteeAttribute(): string
    {
        $bytes = $this->taille;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Supprimer le fichier du storage à la suppression du model
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($pieceJointe) {
            if (Storage::exists($pieceJointe->chemin)) {
                Storage::delete($pieceJointe->chemin);
            }
        });
    }
}