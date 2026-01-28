<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'code', 'responsable_id'];

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function membres(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function courriersRecus(): HasMany
{
    return $this->hasMany(Courrier::class, 'service_destinataire_id');
}

public function courriersEmis(): HasMany
{
    return $this->hasMany(Courrier::class, 'service_emetteur_id');
}
}
