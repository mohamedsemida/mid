@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<h2>My Profile</h2>

<div class="user-info">
    <h3>Account Information</h3>
    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Role:</strong> {{ $user->role }}</p>
    <p><strong>Member Since:</strong> {{ $user->created_at->format('F d, Y') }}</p>
</div>

<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 10px; margin: 20px 0;">
    <h3 style="color: white;">Credit Balance</h3>
    <p style="font-size: 48px; font-weight: bold; margin: 10px 0;">${{ number_format($user->credit_balance, 2) }}</p>
    @if($user->credit_balance < 10)
        <p style="background: rgba(255,255,255,0.2); padding: 10px; border-radius: 5px;">
            ⚠️ Your credit balance is low. Please contact admin to add more credit.
        </p>
    @endif
</div>

<h3>Recent Purchases</h3>
@if($recentPurchases->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentPurchases as $purchase)
            <tr>
                <td>{{ $purchase->product->name }}</td>
                <td>{{ $purchase->quantity }}</td>
                <td>${{ number_format($purchase->total_price, 2) }}</td>
                <td>{{ $purchase->created_at->format('M d, Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top: 15px;"><a href="{{ route('profile.purchases') }}">View All Purchases</a></p>
@else
    <p>No purchases yet. <a href="{{ route('store.index') }}">Start shopping!</a></p>
@endif
@endsection
