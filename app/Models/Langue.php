<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Langue extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $fillable = ['LANGUE'];
    
    //assotiation
    public function candidats()
    {
        return $this->belongsToMany(Candidat::class, 'connaitres')
                    ->withPivot('COMPRENDRE', 'LIRE', 'ECRIRE', 'PARLER');
    }
}
