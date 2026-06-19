<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PosteUniversitaire extends Model
{
    
    use HasFactory;
    use SoftDeletes;

    protected $fillable=['candidat_id','NOMC','ADRC','NBRENF','DONT','ACHARGE','RECHERCHE'];

    //1 *
    public function sejours():HasMany {
        return $this->hasMany(Sejours::class);
    }

    //1 *
    public function profession():HasMany {
        return $this->hasMany(Profession::class);
    }


    //heritage
    public function candidat(): HasOne
    {
        return $this->hasOne(Candidat::class,'id', 'candidat_id');
    }


    
}
