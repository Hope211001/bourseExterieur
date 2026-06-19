<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contenir extends Model
{
    use HasFactory;
    use SoftDeletes;

    
    // protected $table = 'contenirs';
    // protected $primaryKey = null; // Indiquez que la table n'a pas de clé primaire explicite
    // public $incrementing = false; // Désactive l'incrémentation automatique pour la clé primaire

    protected $fillable = ['demande_id','bourse_id','piece_id','SPECIALITE','CONFIRMER'];

    protected $casts = [
        'CONFIRMER' => 'boolean',
    ];

    //avoir beaucoup de demande
    public function demande(): BelongsTo
    {
        return $this->belongsTo(Demande::class);
    }

    //avoir beaucoup de bourse
    public function bourse(): BelongsTo
    {
        return $this->belongsTo(Bourse::class);
    }


}
