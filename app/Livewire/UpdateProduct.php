<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateProduct extends Component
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

    public $product;

    public function mount(Product $product) {
        $this->product = $product;
        $this->name = $product->name;
        $this->price = $product->price;
        $this->description = $product->description;
    }

    public function save() {
        $this->validate();
        
        $product = Product::find($this->product->id);
        $product->name = $this->name;
        $product->price = $this->price;
        $product->description = $this->description;
        if ($this->photo) {
            // If a new photo is uploaded, delete the old one from storage
            if ($this->product->photo && Storage::disk('public')->exists($this->product->photo)) {
                Storage::disk('public')->delete($this->product->photo);
            }
            // Store the new photo in 'storage/app/public/photos'
            $product->photo = $this->photo->store('photos', 'public');
        }

        $product->save();

        $this->reset();
        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.update-product');
    }
}
