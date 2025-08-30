<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class OrderController extends Controller
{
public function index()
{
    $cartItems = \Darryldecode\Cart\Facades\CartFacade::getContent();

    // Adapter le format à ce que ta vue attend
    $selectedProducts = $cartItems->map(function ($item) {
        return (object)[
            'name'     => $item->name,
            'quantity' => $item->quantity,
            'price'    => $item->price,
        ];
    });

    $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);

    return view('checkout-panier', compact('selectedProducts', 'total'));
}


    public function store(Request $request, $id)
    {
        // Validation des données
        $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'phone'        => 'required|string|max:20',
            'address'      => 'required|string|max:255',
            'city'         => 'required|string|max:100',
            'appartement'  => 'nullable|string|max:100',
            'postal_code'  => 'nullable|string|max:20',
            'color'        => 'nullable|string|max:50',
            'size'         => 'nullable|string|max:50',
            'quantity'     => 'nullable|integer|min:1',
        ]);

        $product   = Product::findOrFail($id);
        $quantity  = $request->input('quantity', 1);
        $totalPrice = $product->price * $quantity;

        // Création de la commande
        Order::create([
            'product_id'     => $product->id,
            'first_name'     => $request->first_name,
            'last_name'      => $request->last_name,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'appartement'    => $request->appartement,
            'postal_code'    => $request->postal_code,
            'city'           => $request->city,
            'color'          => $request->color,
            'size'           => $request->size,
            'quantity'       => $quantity,
            'total_price'    => $totalPrice,
            'payment_method' => $request->payment ?? 'cash',
        ]);

    return redirect()->back()->with('success', 'Merci pour votre commande !');
    }

    /**
     * Enregistrer une commande à partir du panier
     */
    public function storePanier(Request $request)
    {
        // Validation
        $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'phone'        => 'required|string|max:20',
            'address'      => 'required|string|max:255',
            'city'         => 'required|string|max:100',
            'appartement'  => 'nullable|string|max:100',
            'postal_code'  => 'nullable|string|max:20',
        ]);

        $items = Cart::getContent();

        if ($items->isEmpty()) {
            return redirect()
                ->route('order.panier')
                ->with('error', 'Votre panier est vide.');
        }

        foreach ($items as $item) {
            $totalPrice = $item->price * $item->quantity;

            Order::create([
                'product_id'     => $item->id,
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'appartement'    => $request->appartement,
                'postal_code'    => $request->postal_code,
                'city'           => $request->city,
                'color'          => $item->attributes->color ?? null,
                'size'           => $item->attributes->size ?? null,
                'quantity'       => $item->quantity,
                'total_price'    => $totalPrice,
                'payment_method' => $request->payment ?? 'cash',
            ]);
        }

        // Vider le panier après commande
        Cart::clear();

    return redirect()->back()->with('success', 'Merci pour votre commande !');
    }
}
