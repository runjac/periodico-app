<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Control extends Model
{
    use HasFactory;
    protected $fillable=[
        'date',
    ];

    public function inputs() { 
        return $this->hasMany(Input::class, 'id_control'); 
    }
}
