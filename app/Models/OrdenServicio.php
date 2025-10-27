<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenServicio extends Model
{
    use HasFactory;

    protected $table = 'ordenes_servicio';

    protected $fillable = [
        'cliente',
        'proyecto',
        'tecnico_id',
        'supervisor_id',
        'estado',
        'fecha_inicio',
        'fecha_fin',
    ];

    // Relación con técnico
    public function tecnico()
    {
        return $this->belongsTo(Usuario::class, 'tecnico_id');
    }

    // Relación con supervisor
    public function supervisor()
    {
        return $this->belongsTo(Usuario::class, 'supervisor_id');
    }

    // Relación muchos a muchos con materiales
    public function materiales()
    {
        return $this->belongsToMany(Material::class, 'orden_material', 'orden_id', 'material_id');
    }
}
