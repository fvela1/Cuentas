<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    /**
     * Listar todos los bancos.
     */
    public function index()
    {
        $banks = Bank::latest()->get();
        return view('banks.index', compact('banks'));
    }

    /**
     * Guardar un nuevo banco.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:banks,name',
        ]);

        Bank::create($validated);

        return redirect()->route('banks.index')->with('success', 'Banco agregado exitosamente.');
    }

    /**
     * Muestra el formulario para editar un banco.
     */
    public function edit(Bank $bank)
    {
        return view('banks.edit', compact('bank'));
    }

    /**
     * Actualizar el nombre del banco.
     */
    public function update(Request $request, Bank $bank)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:banks,name,' . $bank->id,
        ]);

        $bank->update($validated);

        return redirect()->route('banks.index')->with('success', 'Banco actualizado exitosamente.');
    }

    /**
     * Eliminar un banco.
     */
    public function destroy(Bank $bank)
    {
        // Nota de seguridad: Laravel evitará que lo borres si hay transacciones amarradas a él
        try {
            $bank->delete();
            return redirect()->route('banks.index')->with('success', 'Banco eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('banks.index')->with('error', 'No se puede eliminar este banco porque ya tiene cuentas registradas.');
        }
    }
}