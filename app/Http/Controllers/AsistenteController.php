<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class AsistenteController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::whereHas('productos', function ($q) {
            $q->where('activo', true)->where('stock', '>', 0);
        })->get();

        $disponibles = Producto::where('activo', true)
    ->where('stock', '>', 0)
    ->with('categoria')
    ->orderBy('nombre')
    ->get();

        $sugerencias = collect();
        $presupuesto = null;
        $semilla = 0;
        $agotado = false;

        if ($request->filled('presupuesto')) {
            $datos = $request->validate([
                'presupuesto' => 'required|numeric|min:1|max:5000',
                'categorias' => 'nullable|array',
                'categorias.*' => 'exists:categorias,id',
                'semilla' => 'nullable|integer|min:0|max:500',
            ], [
                'presupuesto.numeric' => 'Escribe tu presupuesto solo con números.',
                'presupuesto.min' => 'El presupuesto debe ser de al menos S/ 1.',
                'presupuesto.max' => 'Para montos tan altos, escríbenos por WhatsApp.',
            ]);

            $presupuesto = (float) $datos['presupuesto'];
            $semilla = (int) ($datos['semilla'] ?? 0);

            $query = Producto::where('activo', true)
                ->where('stock', '>', 0)
                ->where('precio', '<=', $presupuesto)
                ->with('categoria');

            if (!empty($datos['categorias'])) {
                $query->whereIn('categoria_id', $datos['categorias']);
            }

            $productos = $query->get();

            // "Huella" de la búsqueda: si cambia el presupuesto o las categorías, se empieza de cero
            $huella = md5($presupuesto . '|' . collect($datos['categorias'] ?? [])->sort()->implode(','));
            $vistos = ($semilla > 0 && session('asistente.huella') === $huella)
                ? session('asistente.vistos', [])
                : [];

            if ($semilla === 0) {
                $modos = [
                    'valor' => ['Mejor aprovechamiento', 'Los productos de mayor valor que caben en tu presupuesto.'],
                    'variedad' => ['Más variedad', 'Un poco de cada categoría, empezando por lo más accesible.'],
                    'mixta' => ['Selección sorpresa', 'Una combinación distinta para sorprender.'],
                ];

                foreach ($modos as $modo => [$titulo, $descripcion]) {
                    $items = $this->armar($productos, $presupuesto, $modo);
                    if ($items->isEmpty()) {
                        continue;
                    }

                    $clave = $items->pluck('id')->sort()->implode('-');
                    if (in_array($clave, $vistos)) {
                        continue;
                    }
                    $vistos[] = $clave;
                    $sugerencias->push($this->paquete($titulo, $descripcion, $items, $presupuesto));
                }
            } else {
                $nombres = ['Otra idea', 'Otra combinación', 'Una más para ti'];

                for ($i = 1; $i <= 80 && $sugerencias->count() < 3; $i++) {
                    $items = $this->armarAleatorio($productos, $presupuesto, $semilla * 1000 + $i);
                    if ($items->isEmpty()) {
                        break;
                    }

                    $clave = $items->pluck('id')->sort()->implode('-');
                    if (in_array($clave, $vistos)) {
                        continue;
                    }
                    $vistos[] = $clave;
                    $sugerencias->push($this->paquete(
                        $nombres[$sugerencias->count()],
                        'Una combinación distinta con tu mismo presupuesto.',
                        $items,
                        $presupuesto
                    ));
                }

                $agotado = $sugerencias->isEmpty();
            }

            session(['asistente.huella' => $huella, 'asistente.vistos' => $vistos]);
        }

        return view('tienda.asistente', compact('categorias', 'sugerencias', 'presupuesto', 'semilla', 'agotado', 'disponibles'));

    }

    private function paquete(string $titulo, string $descripcion, $items, float $presupuesto): array
    {
        $total = (float) $items->sum('precio');

        return [
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'productos' => $items,
            'total' => $total,
            'sobrante' => $presupuesto - $total,
            'porcentaje' => min(100, round($total / $presupuesto * 100)),
        ];
    }

    private function armar($productos, float $presupuesto, string $modo)
    {
        $restante = $presupuesto;
        $elegidos = collect();
        $max = 8;

        if ($modo === 'valor') {
            foreach ($productos->sortByDesc('precio') as $p) {
                if ($elegidos->count() >= $max) {
                    break;
                }
                if ((float) $p->precio <= $restante) {
                    $elegidos->push($p);
                    $restante -= (float) $p->precio;
                }
            }
            return $elegidos;
        }

        // Variedad y sorpresa: se reparte entre categorías, una por una
        $colas = $productos->groupBy('categoria_id')->map(function ($grupo) use ($modo, $presupuesto) {
            $ordenado = $modo === 'variedad'
                ? $grupo->sortBy('precio')
                : $grupo->sortBy(fn ($p) => crc32($p->id . '-' . (int) $presupuesto));
            return $ordenado->values()->all();
        })->values()->all();

        do {
            $agrego = false;
            foreach ($colas as $i => $cola) {
                if ($elegidos->count() >= $max) {
                    break 2;
                }
                foreach ($cola as $k => $p) {
                    if ((float) $p->precio <= $restante) {
                        $elegidos->push($p);
                        $restante -= (float) $p->precio;
                        unset($colas[$i][$k]);
                        $agrego = true;
                        break;
                    }
                }
            }
        } while ($agrego);

        return $elegidos;
    }

    // Combinación al azar (pero repetible según la semilla), para "Ver otras opciones"
    private function armarAleatorio($productos, float $presupuesto, int $semilla)
    {
        $orden = $productos->sortBy(fn ($p) => crc32($p->id . '-' . $semilla))->values();
        $objetivo = 2 + (crc32('n' . $semilla) % 5); // entre 2 y 6 productos
        $restante = $presupuesto;
        $elegidos = collect();

        foreach ($orden as $p) {
            if ($elegidos->count() >= 8) {
                break;
            }
            $gastado = $presupuesto - $restante;
            if ($elegidos->count() >= $objetivo && $gastado >= $presupuesto * 0.6) {
                break;
            }
            if ((float) $p->precio <= $restante) {
                $elegidos->push($p);
                $restante -= (float) $p->precio;
            }
        }

        return $elegidos;
    }
}