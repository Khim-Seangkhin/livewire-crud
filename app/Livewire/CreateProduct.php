<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateProduct extends Component
{
    use WithFileUploads;
    
    #[Validate('required')]
    public $name;
    #[Validate('required|numeric')]
    public $price;
     #[Validate('required')]
    public $description;
     #[Validate('image|max:1024')]
    public $photo;

    public function save() {
        $this->validate();
        
        $product = new Product;
        $product->name = $this->name;
        $product->price = $this->price;
        $product->description = $this->description;
        $product->photo = $this->photo->store('photos', 'public');
        $product->save();

        $this->reset();
        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.create-product');
    }
}
