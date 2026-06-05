@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Modificar Banco</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('banks.update', $bank->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Banco</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $bank->name }}" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('banks.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection