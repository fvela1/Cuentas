<?php

    namespace App\Http\Controllers;
    use App\Models\Transaction;
    use App\Models\Category;
    use App\Models\Type;
    use App\Models\Bank;
    use Illuminate\Http\Request;

    class TransactionController extends Controller
    {
        /**
         * Muestra el listado principal de transacciones/cuentas.
         */
        public function index()
        {
            // Con 'with' cargamos las relaciones de un solo golpe para que sea ultra rápido
            $transactions = Transaction::with(['category', 'type', 'bank'])->latest()->get();
            
            return view('transactions.index', compact('transactions'));
        }

        /**
         * Muestra el formulario para crear un nuevo registro.
         */
        public function create()
        {
            // Jalamos tus datos reales de los catálogos para los menús desplegables
            $categories = Category::all();
            $types = Type::all();
            $banks = Bank::all();

            return view('transactions.create', compact('categories', 'types', 'banks'));
        }

        /**
         * Guarda el registro en la base de datos con validación.
         */
        public function store(Request $request)
        {
            // Reglas de validación para asegurar que no entren datos vacíos o incorrectos
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'type_id'     => 'required|exists:types,id',
                'bank_id'     => 'required|exists:banks,id',
                'nombre'      => 'required|string|max:255',
                'numero'      => 'nullable|string|max:255',
                'debito'      => 'nullable|string|max:50',
            ]);

            // Guardar de forma masiva gracias al $fillable que configuramos en el modelo
            Transaction::create($validated);

            // Redireccionar al listado con un mensaje de éxito
            return redirect()->route('transactions.index')->with('success', 'Registro guardado correctamente.');
        }

        /**
         * Muestra el formulario con los datos cargados para editar.
         */
        public function edit(Transaction $transaction)
        {
            // Cargamos los catálogos para que puedas cambiarlos si te equivocaste
            $categories = Category::all();
            $types = Type::all();
            $banks = Bank::all();

            return view('transactions.edit', compact('transaction', 'categories', 'types', 'banks'));
        }

        /**
         * Procesa y actualiza los cambios en la base de datos.
         */
        public function update(Request $request, Transaction $transaction)
        {
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'type_id'     => 'required|exists:types,id',
                'bank_id'     => 'required|exists:banks,id',
                'nombre'      => 'required|string|max:255',
                'numero'      => 'nullable|string|max:255',
                'debito'      => 'nullable|string|max:50',
            ]);

            // Actualiza el registro de forma masiva
            $transaction->update($validated);

            return redirect()->route('transactions.index')->with('success', 'Registro actualizado correctamente.');
        }

        /**
         * Elimina el registro de la base de datos.
         */
        public function destroy(Transaction $transaction)
        {
            $transaction->delete();

            return redirect()->route('transactions.index')->with('success', 'Registro eliminado correctamente.');
        }
    }