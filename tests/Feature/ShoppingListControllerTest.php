<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ShoppingList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingListControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_shopping_lists()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
    }

    public function test_can_create_shopping_list()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/shopping-lists');
        
        $response->assertRedirect();
        $this->assertDatabaseHas('shopping_lists', ['total' => 0]);
    }

    public function test_can_view_shopping_list()
    {
        $user = User::factory()->create();
        $shoppingList = ShoppingList::factory()->create();
        
        $response = $this->actingAs($user)->get("/shopping-lists/{$shoppingList->id}");
        
        $response->assertStatus(200);
    }

    public function test_can_add_product_to_shopping_list()
    {
        $user = User::factory()->create();
        $shoppingList = ShoppingList::factory()->create();
        $product = Product::factory()->create(['price' => 10.00]);
        
        $response = $this->actingAs($user)->post("/shopping-lists/{$shoppingList->id}/products", [
            'product_id' => $product->id,
            'quantity' => 2
        ]);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('shopping_list_products', [
            'shopping_list_id' => $shoppingList->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'total' => 20.00
        ]);
    }

    public function test_can_delete_shopping_list()
    {
        $user = User::factory()->create();
        $shoppingList = ShoppingList::factory()->create();
        
        $response = $this->actingAs($user)->delete("/shopping-lists/{$shoppingList->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('shopping_lists', ['id' => $shoppingList->id]);
    }
}
