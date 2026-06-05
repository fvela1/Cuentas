<?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\TransactionController;
    use App\Http\Controllers\BankController;
    use App\Http\Controllers\CategoryController;
    use App\Http\Controllers\TypeController;

    // Ruta de bienvenida por defecto de Laravel
    Route::get('/', function () {
        return view('welcome');
    });

    // Tu ruta para el control de cuentas
    Route::resource('transactions', TransactionController::class);

    // Rutas para el control de bancos
    Route::resource('banks', BankController::class);

    // Rutas para el control de categorías y tipos podrían ir aquí si decides hacer CRUD para ellos en el futuro
    Route::resource('categories', CategoryController::class);
    Route::resource('types', TypeController::class);
