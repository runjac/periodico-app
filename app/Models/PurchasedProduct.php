<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasedProduct extends Model
{
    use HasFactory;

    protected $table = 'purchased_products';


    protected $fillable = [
        'id_receipt', 
        'id_product', 
        'quantity', 
        'total_price', 
        'stock'
    ];

    public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'id_receipt');
    }

    public function product() 
    {
        return $this->belongsTo(Product::class, 'id_product');
    }

    public $timestamps = false;

}
