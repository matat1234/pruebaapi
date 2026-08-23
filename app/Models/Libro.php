<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Libro extends Model
{
    protected $fillable = [
        'google_id', 'titulo', 'autores', 'editorial', 'portada', 'link_info',
    ];

    public static function buscar($texto, $categoria = null, $pagina = 0)
    {
        $apiKey = config('services.google_books.key') ?? env('GOOGLE_BOOKS_API_KEY');

        // Aplicar filtro de categoría si el usuario selecciona una
        $query = $texto;
        if (!empty($categoria)) {
            $query .= "+subject:" . $categoria;
        }

        // Petición HTTP GET a Google Books con paginación
        $respuesta = Http::get('https://www.googleapis.com/books/v1/volumes', [
            'q'          => $query,
            'startIndex' => $pagina * 10, // Google muestra de 10 en 10
            'maxResults' => 10,
            'key'        => $apiKey
        ]);

        if ($respuesta->successful()) {
            return $respuesta->json();
        }

        return [];
    }
}