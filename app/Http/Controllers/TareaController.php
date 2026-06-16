<?php
namespace App\Http\Controllers;
use App\Models\Tarea;
use App\Models\Proyecto;
use App\Models\EstadoProyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with(['proyecto','estado'])->get();
        return view('tareas.index', compact('tareas'));
    }

    public function crear()
    {
        $proyectos = Proyecto::all();
        $estados   = EstadoProyecto::all();
        return view('tareas.crear', compact('proyectos','estados'));
    }

    public function guardar(Request $request)
    {
        Tarea::create($request->only(['proyecto_id','nombre','asignado_a','fecha_entrega','estado_id']));
        return redirect('/tareas');
    }

    public function editar($id)
    {
        $tarea     = Tarea::findOrFail($id);
        $proyectos = Proyecto::all();
        $estados   = EstadoProyecto::all();
        return view('tareas.editar', compact('tarea','proyectos','estados'));
    }

    public function actualizar(Request $request, $id)
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->update($request->only(['proyecto_id','nombre','asignado_a','fecha_entrega','estado_id']));
        return redirect('/tareas');
    }

    public function eliminar($id)
    {
        Tarea::findOrFail($id)->delete();
        return redirect('/tareas');
    }

    public function consulta2()
    {
        $resultados = DB::select("
            SELECT p.nombre AS proyecto, t.nombre AS tarea,
                   t.asignado_a, t.fecha_entrega, e.nombre AS estado_tarea
            FROM tareas t
            JOIN proyectos p ON t.proyecto_id = p.id
            JOIN estadosproyecto e ON t.estado_id = e.id
        ");
        return view('consultas.consulta2', compact('resultados'));
    }
}   