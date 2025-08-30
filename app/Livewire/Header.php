<?php

namespace App\Livewire;

use Livewire\Component;
use Darryldecode\Cart\Facades\CartFacade as ShoppingCart;

class Header extends Component
{
    public $count = 0;

    protected $listeners = ['cartUpdated' => 'refreshCount'];

    public function mount()
    {
        $this->refreshCount();
    }

    public function refreshCount()
    {
        $this->count = ShoppingCart::getTotalQuantity();
    }

    public function render()
    {
        return view('livewire.header', [
            'count' => $this->count,
        ]);
    }
}
