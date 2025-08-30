<?php

namespace App\Livewire;

use Livewire\Component;
use Darryldecode\Cart\Facades\CartFacade as ShoppingCart;

class AddToCart extends Component
{
    public $product;
      public $color;
    public $size;

    public function mount($product)
    {
        $this->product = $product;
    }

    public function save($color, $size)
    {
        ShoppingCart::add([
            'id'       => $this->product['id'],
            'name'     => $this->product['name'],
            'price'    => $this->product['price'],
            'quantity' => 1,
            'attributes' => [
                'color' => $color,
                'size'  => $size,
                'image' => $this->product['image'] ?? null,
            ],
        ]);

        $this->dispatch('cartUpdated');
    }



    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
