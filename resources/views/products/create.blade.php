@extends('layouts.app')

@section('title', 'Add New Product')

@section('content')
<h2>Add New Product</h2>

<form method="POST" action="{{ route('products.store') }}">
    @csrf
    
    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" step="0.01" min="0" value="{{ old('price') }}" required>
        @error('price')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" required>{{ old('description') }}</textarea>
        @error('description')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Quantity in Stock</label>
        <input type="number" name="quantity_in_stock" min="0" value="{{ old('quantity_in_stock', 0) }}" required>
        @error('quantity_in_stock')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Add Product</button>
    <a href="{{ route('products.index') }}" class="btn btn-primary">Cancel</a>
</form>
@endsection
