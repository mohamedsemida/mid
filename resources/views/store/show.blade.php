@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <h2>{{ $product->name }}</h2>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 10px; margin-top: 20px;">
        <p style="color: #667eea; font-size: 32px; font-weight: bold; margin-bottom: 20px;">
            ${{ number_format($product->price, 2) }}
        </p>
        
        <p style="margin-bottom: 20px; line-height: 1.6;">{{ $product->description }}</p>
        
        <p style="margin-bottom: 20px;"><strong>Available Stock:</strong> {{ $product->quantity_in_stock }} units</p>
        
        @auth
            @if(Auth::user()->role === 'Customer')
                <div class="user-info">
                    <strong>Your Credit Balance:</strong> ${{ number_format(Auth::user()->credit_balance, 2) }}
                </div>
                
                <form method="POST" action="{{ route('store.purchase', $product->id) }}">
                    @csrf
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" min="1" max="{{ $product->quantity_in_stock }}" value="1" required>
                    </div>
                    <button type="submit" class="btn btn-success">Purchase Now</button>
                    <a href="{{ route('store.index') }}" class="btn btn-primary">Back to Store</a>
                </form>
            @else
                <p>Only customers can purchase products.</p>
            @endif
        @else
            <p><a href="{{ route('login') }}">Login</a> to purchase this product.</p>
        @endauth
    </div>
</div>
@endsection
