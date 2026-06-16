<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    public $timestamps = false;
    protected $table = 'tareas';
    protected $fillable = ['proyecto_id', 'nombre', 'asignado_a', 'fecha_entrega', 'estado_id'];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoProyecto::class, 'estado_id');
    }
}