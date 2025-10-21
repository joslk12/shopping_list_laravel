<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoppingList extends Model
{
    use HasFactory;
    
    protected $fillable = ['total'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'shopping_list_products')
                    ->withPivot('quantity', 'total')
                    ->withTimestamps();
    }
}
