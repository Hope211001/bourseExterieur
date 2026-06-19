<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Piece extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ["DIPLOME","RELEVE","BULLETIN1","BULLETIN2","COPIE","AUTRES"];


    //assotiation
    public function demandes(){
        return $this->belongsToMany(Demande::class,'contenirs')
                    ->withPivot('SPECIALITE','CONFIRMER');
    }
}
