<?php
namespace App\Http\Controllers;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function crear()
    {
        return view('clientes.crear');
    }

    public function guardar(Request $request)
    {
        Cliente::create($request->only(['nombre','contacto']));
        return redirect('/clientes');
    }

    public function editar($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.editar', compact('cliente'));
    }

    public function actualizar(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->only(['nombre','contacto']));
        return redirect('/clientes');
    }

    public function eliminar($id)
    {
        Cliente::findOrFail($id)->delete();
        return redirect('/clientes');
    }
}