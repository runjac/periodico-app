<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'photo',
        // Otros campos que sean necesarios
    ];

    public function stock() 
    {
        return $this->hasOne(Stock::class, 'id_product');
    }
    
    public function inputs()
    {
        return $this->hasMany(Input::class, 'id_product');
    }

    public function purchased_products()
    {
        return $this->hasMany(PurchasedProduct::class, 'id_product');
    }

}
