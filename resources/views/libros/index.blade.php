<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Libros Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="text-center mb-4 display-6 fw-bold text-primary">Buscador & Biblioteca Personal</h1>

    @if(session('exito'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            {{ session('exito') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Formulario con Filtro de Categoría -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-10">
            <form method="GET" action="{{ route('libros.index') }}">
                <div class="input-group input-group-lg shadow-sm">
                    <input type="text" name="buscar" class="form-control" 
                           placeholder="Ej: Programación, Historia..." 
                           value="{{ $buscar ?? '' }}" required>
                    
                    <!-- Filtro por Categorías (subject:) -->
                    <select name="categoria" class="form-select fs-6" style="max-width: 200px;">
                        <option value="">Todas las categorías</option>
                        <option value="computers" {{ ($categoria ?? '') == 'computers' ? 'selected' : '' }}>Computación</option>
                        <option value="fiction" {{ ($categoria ?? '') == 'fiction' ? 'selected' : '' }}>Ficción</option>
                        <option value="history" {{ ($categoria ?? '') == 'history' ? 'selected' : '' }}>Historia</option>
                        <option value="science" {{ ($categoria ?? '') == 'science' ? 'selected' : '' }}>Ciencia</option>
                    </select>

                    <button type="submit" class="btn btn-primary px-4">Buscar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pestañas -->
    <ul class="nav nav-tabs mb-4 justify-content-center" id="myTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-bold" id="resultados-tab" data-bs-toggle="tab" data-bs-target="#resultados" type="button">Resultados API</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-bold" id="guardados-tab" data-bs-toggle="tab" data-bs-target="#guardados" type="button">Guardados en MySQL ({{ count($librosGuardados) }})</button>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <!-- RESULTADOS API -->
        <div class="tab-pane fade show active" id="resultados" role="tabpanel">
            @if(isset($libros['items']) && count($libros['items']) > 0)
                <div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
                    @foreach($libros['items'] as $libro)
                        @php
                            $info = $libro['volumeInfo'] ?? [];
                            $portada = $info['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/128x192?text=Sin+Portada';
                            $autores = isset($info['authors']) ? implode(', ', $info['authors']) : 'Desconocido';
                            $editorial = $info['publisher'] ?? 'No disponible';
                        @endphp
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="text-center pt-3 bg-white">
                                    <img src="{{ $portada }}" class="card-img-top img-fluid" style="height: 200px; object-fit: contain;" alt="Portada">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title text-truncate">{{ $info['title'] ?? 'Sin título' }}</h5>
                                    <p class="card-text text-muted small mb-1"><strong>Autor:</strong> {{ $autores }}</p>
                                    <p class="card-text text-muted small mb-3"><strong>Editorial:</strong> {{ $editorial }}</p>
                                    
                                    <form method="POST" action="{{ route('libros.guardar') }}" class="mt-auto">
                                        @csrf
                                        <input type="hidden" name="google_id" value="{{ $libro['id'] }}">
                                        <input type="hidden" name="titulo" value="{{ $info['title'] ?? 'Sin título' }}">
                                        <input type="hidden" name="autores" value="{{ $autores }}">
                                        <input type="hidden" name="editorial" value="{{ $editorial }}">
                                        <input type="hidden" name="portada" value="{{ $portada }}">
                                        <input type="hidden" name="link_info" value="{{ $info['infoLink'] ?? '' }}">
                                        
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-success btn-sm">Guardar en MySQL</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- PAGINACIÓN (startIndex) -->
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded shadow-sm">
                    @if($pagina > 0)
                        <a href="{{ route('libros.index', ['buscar' => $buscar, 'categoria' => $categoria, 'pagina' => $pagina - 1]) }}" class="btn btn-outline-primary">← Anterior</a>
                    @else
                        <div></div>
                    @endif

                    <span class="fw-bold text-muted">Página {{ $pagina + 1 }}</span>

                    <a href="{{ route('libros.index', ['buscar' => $buscar, 'categoria' => $categoria, 'pagina' => $pagina + 1]) }}" class="btn btn-outline-primary">Siguiente →</a>
                </div>
            @elseif($buscar)
                <div class="alert alert-warning text-center">No se encontraron resultados para esta búsqueda.</div>
            @endif
        </div>

        <!-- GUARDADOS EN MYSQL -->
        <div class="tab-pane fade" id="guardados" role="tabpanel">
            @if(count($librosGuardados) > 0)
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach($librosGuardados as $guardado)
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 border-top border-success border-3">
                                <div class="text-center pt-3 bg-white">
                                    <img src="{{ $guardado->portada }}" class="card-img-top img-fluid" style="height: 200px; object-fit: contain;" alt="Portada">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title text-truncate">{{ $guardado->titulo }}</h5>
                                    <p class="card-text text-muted small mb-1"><strong>Autor:</strong> {{ $guardado->autores }}</p>
                                    <p class="card-text text-muted small mb-3"><strong>Editorial:</strong> {{ $guardado->editorial }}</p>
                                    
                                    <form method="POST" action="{{ route('libros.eliminar', $guardado->id) }}" class="mt-auto">
                                        @csrf
                                        @method('DELETE')
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar de BD</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-secondary text-center">No tienes libros guardados en MySQL.</div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>