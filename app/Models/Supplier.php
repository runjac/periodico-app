<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'ruc',
        'razon_social',
        'direccion',
        'estado',
        'condicion',
        'departamento',
        'provincia',
        'distrito',
    ];

    public function receipts()
    {
        return $this->hasMany(Receipt::class, 'id_supplier');
    }
    
}
