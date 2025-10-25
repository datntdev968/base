<div>
    <h2>Product CRUD</h2>

    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    @if ($isEdit)
        <h3>Edit Product</h3>
    @else
        <h3>Create Product</h3>
    @endif

    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
        <div class="form-group">
            <label>Name</label>
            <input type="text" wire:model="name" class="form-control" />
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea wire:model="description" class="form-control"></textarea>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" wire:model="price" class="form-control" />
        </div>

        <div class="form-group">
            <label>Image</label>
            <input type="file" wire:model="image" class="form-control" />
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $isEdit ? 'Update' : 'Create' }}
        </button>
    </form>

    <h3>All Products</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td><img src="{{ Storage::url($product->image) }}" alt="product image" width="100"></td>
                    <td>
                        <button wire:click="edit({{ $product->id }})" class="btn btn-warning">Edit</button>
                        <button wire:click="delete({{ $product->id }})" class="btn btn-danger">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
