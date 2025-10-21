<?php

namespace App\Http\Controllers;

use App\Models\ShoppingList;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShoppingListController extends Controller
{
    public function index()
    {
        $shoppingLists = ShoppingList::with('products')->get();
        return Inertia::render('Dashboard', ['shoppingLists' => $shoppingLists]);
    }

    public function store(Request $request)
    {
        $shoppingList = ShoppingList::create(['total' => 0]);
        return redirect()->route('shopping-lists.show', $shoppingList);
    }

    public function show(ShoppingList $shoppingList)
    {
        $allProducts = Product::all();
        return Inertia::render('shopping-lists/ShoppingList', [
            'shoppingList' => $shoppingList->load('products'),
            'allProducts' => $allProducts
        ]);
    }

    public function addProduct(Request $request, ShoppingList $shoppingList)
    {
        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity ?? 1;
        $total = $product->price * $quantity;

        $shoppingList->products()->attach($product->id, [
            'quantity' => $quantity,
            'total' => $total
        ]);

        $shoppingList->update(['total' => $shoppingList->products()->sum('shopping_list_products.total')]);
        
        return back()->with('success', 'Product added to list');
    }

    public function removeProduct(ShoppingList $shoppingList, Product $product)
    {
        $shoppingList->products()->detach($product->id);
        $shoppingList->update(['total' => $shoppingList->products()->sum('shopping_list_products.total')]);
        
        return back();
    }

    public function destroy(ShoppingList $shoppingList)
    {
        $shoppingList->delete();
        return redirect()->route('dashboard')->with('success', 'Shopping list deleted');
    }
}
