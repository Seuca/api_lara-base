<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Solo permitimos que se guarde el 'name'
    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}