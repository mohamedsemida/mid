@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<h2>Edit Product</h2>

<form method="POST" action="{{ route('products.update', $product->id) }}">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        @error('name')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
        @error('price')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" required>{{ old('description', $product->description) }}</textarea>
        @error('description')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Quantity in Stock</label>
        <input type="number" name="quantity_in_stock" min="0" value="{{ old('quantity_in_stock', $product->quantity_in_stock) }}" required>
        @error('quantity_in_stock')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Update Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-primary">Cancel</a>
</form>
@endsection
