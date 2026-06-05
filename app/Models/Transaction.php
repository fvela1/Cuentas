<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'category_id',
        'type_id',
        'bank_id',
        'nombre',
        'numero',
        'debito'
    ];

    // Relación: Una transacción pertenece a una Categoría
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relación: Una transacción pertenece a un Tipo
    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    // Relación: Una transacción pertenece a un Banco
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }
}
