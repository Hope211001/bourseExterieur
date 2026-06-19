<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Demande extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['candidat_id','matricule','VERIFICATION','COMMISSION','VALIDATION'];

    protected $casts = [
        'VERIFICATION' => 'boolean',
        'VALIDATION' => 'boolean',
        'COMMISSION' => 'boolean',
    ];

    //association contenir
    public function bourses(){
        return $this->belongsToMany(Bourse::class, 'contenirs')
                    ->withPivot('SPECIALITE','CONFIRMER');
    }


    //association contenir
    public function pieces(){
        return $this->belongsToMany(Piece::class, 'contenirs')
                    ->withPivot('SPECIALITE','CONFIRMER');
    }

    //relation 1 *
    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class);
    }


        // Dans le modèle Candidat
        // public function bachelier()
        // {
        //     return $this->hasOneThrough(
        //         Bachelier::class, // Modèle final que vous souhaitez atteindre
        //         Formation::class, // Modèle intermédiaire 1
        //         Piece::class, // Modèle intermédiaire 2
        //         'formation_id', // Clé étrangère dans le modèle intermédiaire 1
        //         'piece_id', // Clé étrangère dans le modèle intermédiaire 2
        //         'candidat_id', // Clé primaire du modèle Candidat
        //         'id' // Clé primaire du modèle Bachelier
        //     );
        // }



    //relation 1 *


}
