<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Formation extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $fillable=[ 
        "filiere_id",
        "serie_id",
        "diplome_id",
        "MENTION",
        "TYPE",
        "MG",
];


    //relation 1 *
    public function serie(): BelongsTo
    {
        return $this->belongsTo(Serie::class);
    }

    //relation 1 *
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }


    //relation 1 *
    public function diplome(): BelongsTo
    {
        return $this->belongsTo(Diplome::class);
    }


    //assotiation
    public function candidats()
    {
        return $this->belongsToMany(Candidat::class, 'suivres')
                    ->withPivot('ANNEE', 'LIEU');
    }

}
