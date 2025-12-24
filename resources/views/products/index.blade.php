@extends('layouts.app')

@section('title', 'Manage Products')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Manage Products</h2>
    <a href="{{ route('products.create') }}" class="btn btn-success">Add New Product</a>
</div>

@if($products->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>{{ $product->quantity_in_stock }}</td>
                <td>{{ Str::limit($product->description, 50) }}</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary" style="margin-right: 5px;">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 20px;">
        {{ $products->links() }}
    </div>
@else
    <p>No products yet. Add your first product!</p>
@endif
@endsection
