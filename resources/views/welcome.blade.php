@extends('layouts.app')

@section('title', 'Welcome to WebSecTest')

@section('content')
<div style="text-align: center; padding: 50px 0;">
    <h1 style="font-size: 48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        Welcome to WebSecTest
    </h1>
    <p style="font-size: 20px; color: #666; margin: 20px 0;">
        Secure Online Product Store with Role-Based Access Control
    </p>
    
    @guest
        <div style="margin-top: 40px;">
            <a href="{{ route('register') }}" class="btn btn-success" style="font-size: 18px; margin: 10px;">Get Started - Register</a>
            <a href="{{ route('login') }}" class="btn btn-primary" style="font-size: 18px; margin: 10px;">Login</a>
        </div>
    @else
        <div style="margin-top: 40px;">
            @if(Auth::user()->role === 'Customer')
                <a href="{{ route('store.index') }}" class="btn btn-primary" style="font-size: 18px;">Browse Products</a>
            @else
                <a href="{{ route('products.index') }}" class="btn btn-primary" style="font-size: 18px;">Manage Products</a>
            @endif
        </div>
    @endguest
    
    <div style="margin-top: 60px; text-align: left; max-width: 800px; margin-left: auto; margin-right: auto;">
        <h3>Features:</h3>
        <ul style="line-height: 2; font-size: 16px;">
            <li>✅ User Registration & Login</li>
            <li>✅ Role-Based Access Control (Admin, Employee, Customer)</li>
            <li>✅ Product Management (CRUD Operations)</li>
            <li>✅ Credit-Based Purchasing System</li>
            <li>✅ Purchase History Tracking</li>
            <li>✅ Employee Management (Admin Only)</li>
            <li>✅ Permission Management (Admin Only)</li>
            <li>✅ Secure Authentication & Authorization</li>
        </ul>
    </div>
</div>
@endsection
