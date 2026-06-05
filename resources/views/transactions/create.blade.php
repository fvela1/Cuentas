@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Nuevo Registro de Cuenta</h4>
            </div>
            <div class="card-body">
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="category_id" class="form-label">Categoría</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="type_id" class="form-label">Tipo</label>
                            <select name="type_id" id="type_id" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="bank_id" class="form-label">Banco</label>
                            <select name="bank_id" id="bank_id" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre / Descripción</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ej: Pago de Luz, Depósito" required>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="numero" class="form-label">Número (Cuenta / Documento)</label>
                            <input type="text" name="numero" id="numero" class="form-control" placeholder="Ej: 4532-XXXX-XXXX o número completo">
                        </div>

                       <div class="mb-4">
                            <label for="debito" class="form-label">No. Tarjeta de Débito</label>
                            <input type="text" name="debito" id="debito" class="form-control" placeholder="Ej: 4532-XXXX-XXXX o número completo">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Registro</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection