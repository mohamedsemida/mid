@extends('layouts.app')

@section('title', 'Purchase History')

@section('content')
<h2>My Purchase History</h2>

<div class="user-info">
    <p><strong>Total Purchases:</strong> {{ $totalPurchases }}</p>
    <p><strong>Total Spent:</strong> ${{ number_format($totalSpent, 2) }}</p>
</div>

@if($purchases->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchases as $purchase)
            <tr>
                <td>{{ $purchase->created_at->format('M d, Y H:i') }}</td>
                <td>{{ $purchase->product->name }}</td>
                <td>{{ $purchase->quantity }}</td>
                <td>${{ number_format($purchase->unit_price, 2) }}</td>
                <td>${{ number_format($purchase->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 20px;">
        {{ $purchases->links() }}
    </div>
@else
    <p>You haven't made any purchases yet.</p>
    <a href="{{ route('store.index') }}" class="btn btn-primary">Browse Products</a>
@endif
@endsection
