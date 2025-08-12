<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_expense', 
        'receipt_type', 
        'serie',
        'number',
        'id_supplier',
        'id_customer',
        'subtotal',
        'igv',
        'total',
        'payment_type',
        'respuesta',
        'payment_mode',
        'address',
        'anulado',
    ];


        public function expense()
        {
            return $this->belongsTo(Expense::class, 'id_expense');
        }

        public function purchasedProducts()
        {
            return $this->hasMany(PurchasedProduct::class, 'id_receipt');
        }

        public function purchasedOthers()
        {
            return $this->hasMany(PurchasedOther::class, 'id_receipt');
        }
      
        public function manualSales()
        {
            return $this->hasMany(ManualSales::class, 'id_receipt');
        }


        public function suppliers()
        {
            return $this->belongsTo(Supplier::class, 'id_supplier');
        }
          public function customers()
        {
            return $this->belongsTo(Customer::class, 'id_customer');
        }

        // una nota de credito puede tener solo un recibo
        public function creditNote()
        {
            return $this->hasOne(CreditNote::class, 'id_receipt');
        }

        // Relación con cuotas
        public function cuotas()
        {
            return $this->hasMany(Cuota::class, 'id_receipt');
        }

        public $timestamps = false;

}
