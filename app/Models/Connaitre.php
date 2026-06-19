<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Connaitre extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'connaitres';
    protected $fillable = ['candidat_id', 'langue_id', 'COMPRENDRE', 'PARLER', 'ECOUTER']; // Spécifiez les champs remplissables selon vos besoins
}
