@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Control de Cuentas y Transacciones</h2>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Nuevo Registro</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Categoría</th>
                        <th>Tipo</th>
                        <th>Banco</th>
                        <th>Nombre / Descripción</th>
                        <th>Número</th>
                        <th>No. Tarjeta Débito</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th> ```
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $transaction->category->name }}</span></td>
                            <td>{{ $transaction->type->name }}</td>
                            <td>{{ $transaction->bank->name }}</td>
                            <td>{{ $transaction->nombre }}</td>
                            <td>{{ $transaction->numero ?? 'N/A' }}</td>
                            <td>{{ $transaction->debito ?? 'N/A' }}</td>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-sm btn-outline-warning text-dark">Editar</a>

                                    <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este registro?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay registros guardados todavía. Haz clic en "+ Nuevo Registro" para empezar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection