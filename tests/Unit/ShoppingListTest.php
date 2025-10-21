<?php

namespace Tests\Unit;

use App\Models\ShoppingList;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShoppingListTest extends TestCase
{
    use RefreshDatabase;

    public function test_shopping_list_has_fillable_attributes()
    {
        $shoppingList = new ShoppingList();
        $this->assertEquals(['total'], $shoppingList->getFillable());
    }

    public function test_shopping_list_belongs_to_many_products()
    {
        $shoppingList = new ShoppingList();
        $relation = $shoppingList->products();
        
        $this->assertEquals('Illuminate\Database\Eloquent\Relations\BelongsToMany', get_class($relation));
    }
}
