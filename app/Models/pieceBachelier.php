<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class pieceBachelier extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['CANDIDAT_ID','IMG_RELEVE','IMG_DIPLOME','IMG_BULLETIN_SECOND','IMG_BULLETIN_PREMIER','IMG_COPIE','IMG_AUTRE'];
    public function candidat():BelongsTo{
        return $this->belongsTo(Candidat::class);
    }
}
