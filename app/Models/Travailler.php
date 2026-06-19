<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Travailler extends Model
{
    use HasFactory;
    protected $fillable = ["RESPONSABILITE","DATE_DEBUT","DATE_FIN","LIEU","TYPE_ACTIVITE","candidat_id","profession_id"];
}
