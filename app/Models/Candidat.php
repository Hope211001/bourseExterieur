<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

    class Candidat extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $fillable = [
        'NOM','PRENOM','ADRESSE','DATE_NAISSANCE',
        'LIEU_NAISSANCE','SEXE','SITUATION_FAMILIALE',
        'TELC','EMAIL','ADRU','TELU','PHOTO','NATIONALITE',
        'AGE','province_id',
    ];


    //heritage

    public function bachelier(): HasOne {
        return $this->hasOne(Bachelier::class, 'candidat_id', 'id');
    }

    public function universitaire(): HasOne {
        return $this->hasOne(PosteUniversitaire::class, 'candidat_id', 'id');
    }

    //assotiation
    public function langues()
    {
        return $this->belongsToMany(Langue::class, 'connaitres')
                    ->withPivot('COMPRENDRE', 'LIRE', 'ECRIRE', 'PARLER');
    }

    //assotiation
    public function formations()
    {
        return $this->belongsToMany(Formation::class, 'suivres')
                    ->withPivot('ANNEE', 'LIEU');
    }


    //assotiation
    public function professions()
    {
        return $this->belongsToMany(Profession::class, 'travaillers')
                    ->withPivot("RESPONSABILITE","DATE_DEBUT","DATE_FIN","LIEU","TYPE_ACTIVITE");
    }

    //relation 1 *
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }


    //relation 1 *
    public function demande(): HasMany
    {
        return $this->hasMany(Demande::class);
    }

    //relation 1 *
    public function sejours(): HasMany
    {
        return $this->hasMany(Sejours::class);
    }


}

