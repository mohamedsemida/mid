@extends('layouts.app')

@section('title', 'Manage Permissions')

@section('content')
<h2>Manage Permissions</h2>

<div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
    <h3>Add New Permission</h3>
    <form method="POST" action="{{ route('admin.permissions.store') }}">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 3fr 1fr; gap: 10px; align-items: end;">
            <div class="form-group" style="margin: 0;">
                <label>Permission Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group" style="margin: 0;">
                <label>Description</label>
                <input type="text" name="description">
            </div>
            <button type="submit" class="btn btn-success">Add</button>
        </div>
    </form>
</div>

@if($permissions->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permissions as $permission)
            <tr>
                <td>{{ $permission->name }}</td>
                <td>{{ $permission->description }}</td>
                <td>
                    <form action="{{ route('admin.permissions.destroy', $permission->id) }}" method="POST" style="display: inline;">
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
        {{ $permissions->links() }}
    </div>
@else
    <p>No permissions yet. Add your first permission!</p>
@endif
@endsection
