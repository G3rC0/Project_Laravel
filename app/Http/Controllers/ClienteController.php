<?php
namespace App\Http\Controllers;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function crear()
    {
        return view('clientes.crear');
    }

    public function guardar(Request $request)
    {
        Cliente::create($request->only(['nombre','contacto']));
        return redirect('/');
    }
}