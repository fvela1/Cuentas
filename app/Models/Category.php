<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $fillable = ['name'];

    /**
     * Get the transactions for the category.
     **/
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
