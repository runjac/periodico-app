<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditNote extends Model
{
    use HasFactory;
    protected $table = 'credit_note';
    protected $fillable = [
        'id_receipt',
        'serie',
        'correlativo',
        'recibo_anterior',
    ];


    public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'id_receipt'); // CORRECTO
    }
    
    public $timestamps = false;
}
