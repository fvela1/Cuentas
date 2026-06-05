<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    /**
     * Listar todos los tipos.
     */
    public function index()
    {
        $types = Type::latest()->get();
        return view('types.index', compact('types'));
    }

    /**
     * Guardar un nuevo tipo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:types,name',
        ]);

        Type::create($validated);

        return redirect()->route('types.index')->with('success', 'Tipo agregado exitosamente.');
    }

    /**
     * Muestra el formulario para editar un tipo.
     */
    public function edit(Type $type)
    {
        return view('types.edit', compact('type'));
    }

    /**
     * Actualizar el nombre del tipo.
     */
    public function update(Request $request, Type $type)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:types,name,' . $type->id,
        ]);

        $type->update($validated);

        return redirect()->route('types.index')->with('success', 'Tipo actualizado exitosamente.');
    }

    /**
     * Eliminar un tipo.
     */
    public function destroy(Type $type)
    {
        // Nota de seguridad: Laravel evitará que lo borres si hay transacciones amarradas a él
        try {
            $type->delete();
            return redirect()->route('types.index')->with('success', 'Tipo eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('types.index')->with('error', 'No se puede eliminar este tipo porque ya tiene cuentas registradas.');
        }
    }
}