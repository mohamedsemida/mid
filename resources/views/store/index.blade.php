@extends('layouts.app')

@section('title', 'Store')

@section('content')
<h2>Available Products</h2>

@if($products->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
        @foreach($products as $product)
        <div style="border: 2px solid #ddd; border-radius: 10px; padding: 20px; transition: all 0.3s;">
            <h3>{{ $product->name }}</h3>
            <p style="color: #667eea; font-size: 24px; font-weight: bold; margin: 10px 0;">${{ number_format($product->price, 2) }}</p>
            <p style="color: #666;">{{ Str::limit($product->description, 100) }}</p>
            <p style="margin: 10px 0;"><strong>In Stock:</strong> {{ $product->quantity_in_stock }} units</p>
            <a href="{{ route('store.show', $product->id) }}" class="btn btn-primary">View Details</a>
        </div>
        @endforeach
    </div>
    
    <div style="margin-top: 30px;">
        {{ $products->links() }}
    </div>
@else
    <p>No products available at the moment.</p>
@endif
@endsection
