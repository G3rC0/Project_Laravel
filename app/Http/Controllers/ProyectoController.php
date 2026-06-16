<?php
namespace App\Http\Controllers;
use App\Models\Proyecto;
use App\Models\Cliente;
use App\Models\EstadoProyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyectoController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::with(['cliente', 'estado'])->get();
        return view('proyectos.index', compact('proyectos'));
    }

    public function crear()
    {
        $clientes = Cliente::all();
        $estados  = EstadoProyecto::all();
        return view('proyectos.crear', compact('clientes', 'estados'));
    }

    public function guardar(Request $request)
    {
        Proyecto::create($request->only(['nombre','descripcion','cliente_id','estado_id']));
        return redirect('/');
    }

    public function editar($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $clientes = Cliente::all();
        $estados  = EstadoProyecto::all();
        return view('proyectos.editar', compact('proyecto', 'clientes', 'estados'));
    }

    public function actualizar(Request $request, $id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->update($request->only(['nombre','descripcion','cliente_id','estado_id']));
        return redirect('/');
    }

    public function eliminar($id)
    {
        Proyecto::findOrFail($id)->delete();
        return redirect('/');
    }

    public function consulta1()
    {
        $resultados = DB::select("
            SELECT c.nombre AS cliente, COUNT(p.id) AS total_proyectos
            FROM clientes c
            LEFT JOIN proyectos p ON c.id = p.cliente_id
            GROUP BY c.id, c.nombre
        ");
        return view('consultas.consulta1', compact('resultados'));
    }
}