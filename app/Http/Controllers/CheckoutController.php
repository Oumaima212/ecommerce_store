<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as ShoppingCart;

class CheckoutController extends Controller
{


    public function checkout(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity', 1);
        $color = $request->input('color');
        $size = $request->input('size');

        return view('checkout', compact('product', 'quantity', 'color', 'size'));
    }

public function checkoutPanier()
{
    // Récupérer tout le panier
    $selectedProducts = ShoppingCart::getContent();

    // Calculer le total
    $total = $selectedProducts->sum(function ($item) {
        return $item->price * $item->quantity;
    });

    return view('checkout-panier', compact('selectedProducts', 'total'));
}


}
