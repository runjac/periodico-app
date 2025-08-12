<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasedOther extends Model
{
    use HasFactory;

    
    protected $table = 'purchased_others';

    protected $fillable = [
        'id_receipt', 
        'detail', 
        'amount',
        'total_price',
        'price_unit'
    ];

    // Modelo hijo que pertenece a Receipt
    public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'id_receipt'); // CORRECTO
    }
    

 
    public $timestamps = false;

}
