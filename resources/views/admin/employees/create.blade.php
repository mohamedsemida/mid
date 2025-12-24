@extends('layouts.app')

@section('title', 'Create Employee')

@section('content')
<h2>Create Employee Account</h2>

<form method="POST" action="{{ route('admin.employees.store') }}">
    @csrf
    
    <div class="form-group">
        <label>Employee Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
        @error('password')
            <span style="color: red;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
    </div>

    <button type="submit" class="btn btn-success">Create Employee</button>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-primary">Cancel</a>
</form>
@endsection
