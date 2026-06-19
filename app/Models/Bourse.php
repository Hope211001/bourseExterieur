<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bourse extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['pays_id','DIPLOME','SANTE','AGE','FILIERE','LANGUES','AUTRE','FICHE'];

    protected $casts = [
        'FICHE' => 'boolean',
    ];
    
    //assotiation
    public function demandes(){
        return $this->belongsToMany(Demande::class,'contenirs')
                    ->withPivot('SPECIALITE','CONFIRMER');
    }

    public function pays()
    {
        return $this->belongsTo(Pays::class);
    }
    //relation 1 *
    // public function demande_pays(): HasMany{
    //     return $this->hasMany(demande_pays::class, 'id','demande_pays_id');

}
