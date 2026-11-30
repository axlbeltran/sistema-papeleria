<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarCategoriaRequest;
use App\Http\Requests\GuardarCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::query()
            ->withExists('productos')
            ->latest()
            ->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function store(GuardarCategoriaRequest $request): RedirectResponse
    {
        Categoria::create($request->validated());

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'La categoría fue registrada correctamente.');
    }

    public function show(Categoria $categoria): View
    {
        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(
        ActualizarCategoriaRequest $request,
        Categoria $categoria
    ): RedirectResponse {
        $categoria->update($request->validated());

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'La categoría fue actualizada correctamente.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->productos()->exists()) {
            $categoria->update(['activo' => false]);

            return redirect()
                ->route('categorias.index')
                ->with('exito', 'La categoría fue inhabilitada porque tiene productos asociados. Los productos se conservan.');
        }

        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'La categoría fue eliminada correctamente.');
    }
}