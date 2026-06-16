<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    public $timestamps = false;
    protected $table = 'proyectos';
    protected $fillable = ['nombre', 'descripcion', 'cliente_id', 'estado_id'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoProyecto::class, 'estado_id');
    }
}