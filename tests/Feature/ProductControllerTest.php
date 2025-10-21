<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_products_page()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/products');
        
        $response->assertStatus(200);
    }

    public function test_can_create_product()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/products', [
            'name' => 'Test Product',
            'price' => 10.50
        ]);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'price' => 10.50
        ]);
    }

    public function test_can_update_product()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        
        $response = $this->actingAs($user)->put("/products/{$product->id}", [
            'name' => 'Updated Product',
            'price' => 15.75
        ]);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'price' => 15.75
        ]);
    }

    public function test_can_delete_product()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        
        $response = $this->actingAs($user)->delete("/products/{$product->id}");
        
        $response->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
