<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Serie extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['SERIE','TYPE'];

    //relation 1 *
    public function formation(): HasMany
    {
        return $this->hasMany(Formation::class);
    }
}
