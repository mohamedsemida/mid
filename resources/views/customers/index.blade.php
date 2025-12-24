@extends('layouts.app')

@section('title', 'Registered Customers')

@section('content')
<h2>Registered Customers</h2>

@if($customers->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Credit Balance</th>
                <th>Registered Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>${{ number_format($customer->credit_balance, 2) }}</td>
                <td>{{ $customer->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 20px;">
        {{ $customers->links() }}
    </div>
@else
    <p>No customers registered yet.</p>
@endif
@endsection
