<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectronicSales extends Model
{
    use HasFactory;
        protected $table = 'electronic_sales';
        protected $fillable = [
            'sale_id',
            'product_id',
            'quantity',
            'price',
            'total',
            'sale_date',
            'customer_id',
            'payment_method',
            'status',       
            'created_at',
            'updated_at'
        ];     

          public $timestamps = false;
}
