<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Illuminate\Http\Request;
use Livewire\WithFileUploads;

class ProductCrud extends Component
{
    use WithFileUploads;

    public $name, $description, $price, $image, $productId;
    public $isEdit = false;

    public function mounts() {}

    public function render()
    {
        $products = Product::all();
        return view('livewire.product-crud', compact('products'));
    }

    public function store()
    {
        $credentials =  $this->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'image|max:1024', 
        ]);

        $credentials['image'] = $this->image ? $this->image->store('products', 'public') : null;

        Product::create($credentials);

        $this->resetFields();

        session()->flash('message', 'Product created successfully!');
    }

    public function edit($productId)
    {
        $product = Product::find($productId);
        $this->productId = $product->id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
        ]);

        $product = Product::find($this->productId);
        $imagePath = $this->image ? $this->image->store('products', 'public') : $product->image;

        $product->update([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'image' => $imagePath,
        ]);

        $this->resetFields();
        session()->flash('message', 'Product updated successfully!');
    }

    public function delete($productId)
    {
        Product::find($productId)->delete();
        session()->flash('message', 'Product deleted successfully!');
    }

    private function resetFields()
    {
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->image = null;
        $this->isEdit = false;
    }
}
