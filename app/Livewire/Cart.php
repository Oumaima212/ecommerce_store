<?php

namespace App\Livewire;

use Livewire\Component;
use Darryldecode\Cart\Facades\CartFacade as ShoppingCart;

class Cart extends Component
{
    public $items = [];
    public $selectedItems = [];
    public $count = 0;
    public $itemsTotal = 0;

    protected $listeners = ['cartUpdated' => 'refreshCart'];

    public function mount()
    {
        $this->refreshCart();
        // Par défaut tout coché
        $this->selectedItems = ShoppingCart::getContent()->pluck('id')->toArray();
    }

    public function goToCheckout()
    {
        // Sauvegarder uniquement les IDs cochés
        session()->put('checkout_items', $this->selectedItems);
        return redirect()->route('checkout.panier');
    }

    public function refreshCart()
    {
        $this->items      = ShoppingCart::getContent()->toArray();
        $this->count      = ShoppingCart::getTotalQuantity();
        $this->itemsTotal = ShoppingCart::getTotal();

        // ⚡ Notifie les autres composants (comme le header) de se rafraîchir
        $this->dispatch('cartUpdated');
    }

    public function updateQuantity($id, $quantity)
    {
        $quantity = max(1, (int) $quantity); // éviter les valeurs < 1
        ShoppingCart::update($id, [
            'quantity' => [
                'relative' => false,
                'value' => $quantity
            ]
        ]);

        $this->refreshCart();
    }

    public function removeItem($id)
    {
        ShoppingCart::remove($id);
        $this->refreshCart(); // On recharge les données
    }

    public function render()
    {
        return view('livewire.cart', [
            'items'      => $this->items,
            'count'      => $this->count,
            'itemsTotal' => $this->itemsTotal,
        ]);
    }
}
