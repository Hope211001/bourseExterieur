<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profession extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ["FONCTION"];

    public function posteUniversitaire():HasOne {
        return $this->hasOne(PosteUniversitaire::class);
    }


    //assotiation
    public function candidats()
    {
        return $this->belongsToMany(Candidat::class, 'travaillers')
                    ->withPivot("RESPONSABILITE","DATE_DEBUT","DATE_FIN","LIEU","TYPE_ACTIVITE");
    }
}
