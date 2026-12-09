<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
   protected $fillable = ['user_id', 'total', 'estado', 'telefono', 'direccion', 'metodo_pago', 'estado_pago', 'notas', 'comprobante', 'motivo_rechazo'];

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }

    public function user()
{
    return $this->belongsTo(User::class);
}
}