<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuota extends Model
{
    use HasFactory;

    protected $table = 'cuotas';

    protected $fillable = [
        'id_receipt',
        'numero_cuota',
        'fecha_vencimiento',
        'monto',
        'estado',
        'fecha_pago'
    ];

    public $timestamps = true;

    // Relación con Receipt
    public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'id_receipt');
    }
}
