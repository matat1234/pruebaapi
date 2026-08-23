<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $categoria = $request->input('categoria');
        $pagina = (int) $request->input('pagina', 0); // Página actual (empieza en 0)

        $libros = [];

        if ($buscar) {
            $libros = Libro::buscar($buscar, $categoria, $pagina);
        }

        $librosGuardados = Libro::latest()->get();

        return view('libros.index', compact('buscar', 'categoria', 'pagina', 'libros', 'librosGuardados'));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'google_id' => 'required',
            'titulo'    => 'required',
        ]);

        Libro::updateOrCreate(
            ['google_id' => $request->input('google_id')],
            [
                'titulo'    => $request->input('titulo'),
                'autores'   => $request->input('autores'),
                'editorial' => $request->input('editorial'),
                'portada'   => $request->input('portada'),
                'link_info' => $request->input('link_info'),
            ]
        );

        return redirect()->back()->with('exito', '¡Libro guardado en MySQL!');
    }

    public function eliminar($id)
    {
        Libro::findOrFail($id)->delete();
        return redirect()->back()->with('exito', 'Libro eliminado de MySQL.');
    }
}