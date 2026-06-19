<?php

namespace App\Models;

use App\Models\Candidat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bachelier extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable=['MG','candidat_id','NOMM','NOMP','NOMT','PROM','PROFP','PROFT','NBRFS'];

    //heritage
    public function candidat(): HasOne
    {
        return $this->hasOne(Candidat::class,'id', 'candidat_id');
    }


}
