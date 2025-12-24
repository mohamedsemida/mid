@extends('layouts.app')

@section('title', 'Manage Employees')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Manage Employees</h2>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-success">Create New Employee</a>
</div>

@if($employees->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 20px;">
        {{ $employees->links() }}
    </div>
@else
    <p>No employees yet. Create your first employee!</p>
@endif
@endsection
