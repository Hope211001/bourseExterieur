<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sejours extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ["candidat_id","SEJOURS_ANNEE","NATURE","ORGANISME_ACCUEIL","BOURSE_FINANCEMENT"];

    public function posteUniversitaire():HasOne {
        return $this->hasOne(PosteUniversitaire::class);
    }

    //relation 1 *
    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class);
    }

}
