<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pays extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['PAYS'];

    //bourse    
    public function bourse()
    {
        return $this->hasMany(Bourse::class);
    }
}