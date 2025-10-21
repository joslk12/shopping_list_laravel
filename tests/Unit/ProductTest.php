<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_has_fillable_attributes()
    {
        $product = new Product();
        $this->assertEquals(['name', 'price'], $product->getFillable());
    }

    public function test_product_belongs_to_many_shopping_lists()
    {
        $product = new Product();
        $relation = $product->shoppingLists();
        
        $this->assertEquals('Illuminate\Database\Eloquent\Relations\BelongsToMany', get_class($relation));
    }
}
