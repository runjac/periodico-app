<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Process extends Model
{
    use HasFactory;
     protected $fillable=[
        'description',
        'modulo',
        'codigo_modulo',
        'id_user',
        'user',
    ];

}
