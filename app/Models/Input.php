<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Input extends Model
{
    use HasFactory;

    protected $fillable=[
        'id_product',
        'amount',
        'id_control',
        'stock',
    ];

     public function control() 
    {
        return $this->belongsTo(Control::class, 'id_control');
    }
    
    public function product() 
    {
        return $this->belongsTo(Product::class, 'id_product');
    }
}
