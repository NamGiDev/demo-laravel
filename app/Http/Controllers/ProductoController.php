<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductoController extends Controller
{
    /*public function index(){

        $productos = Producto::all();

        return view('productos.index', compact('productos'));
    }*/

    public function index()
    {
        return Inertia::render('Products/Index', [
            // Pasa los productos paginados al componente Vue
            'productos' => Producto::paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        // 1. Validación de los datos
        $validatedData = $request->validate([
            'nombre' => ['required', 'string', 'max:20'], // Máximo 20 caracteres
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99'], // Ajuste al decimal(8, 2)
            'descripcion' => ['required', 'string', 'max:50'], // Máximo 50 caracteres
        ]);

        // 2. Creación del producto
        Producto::create($validatedData);

        // 3. Redirección Inertia (regresa a la lista con un mensaje de éxito)
        return redirect()->route('productos.index')
                         ->with('success', 'Producto creado exitosamente.');
    }
}
