<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'usuario_id',
        'orden_id',
        'fecha',
        'horas_trabajadas',
        'observaciones',
    ];

    // Relación con el técnico
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Relación con la orden de servicio
    public function orden()
    {
        return $this->belongsTo(OrdenServicio::class, 'orden_id');
    }
}
