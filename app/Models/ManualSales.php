<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualSales extends Model
{
    use HasFactory;
        protected $table = 'manual_sales';
       
        protected $fillable = [
            'id_receipt', 
            'detail', 
            'amount',
            'total_price',
            'unit_price',
        ];

        public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'id_receipt'); // CORRECTO
    }
    

          public $timestamps = false;
}
