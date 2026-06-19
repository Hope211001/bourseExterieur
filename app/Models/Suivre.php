<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suivre extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['ANNEE','LIEU','candidat_id','formation_id','MENTION','FILIERE','MG'];
}
