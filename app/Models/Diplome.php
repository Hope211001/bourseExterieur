<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Diplome extends Model
{
    use HasFactory;
    protected $fillable = ['DIPLOME','TYPE'];

    //relation 1 *
    public function formation(): HasMany
    {
        return $this->hasMany(Formation::class);
    }
}
