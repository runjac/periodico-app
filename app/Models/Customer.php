<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'dni',
        'phone',
        'direccion',
        'estado',
        'condicion',
        'departamento',
        'provincia',
        'distrito',
        'tipodocumento',
    ];

 public function receipts()
    {
        return $this->hasMany(Receipt::class, 'id_customer');
    }

}
