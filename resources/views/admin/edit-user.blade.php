@extends('layout')

@section('content')
<div class="container py-5">
    <h2>Edit User</h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input name="name" class="form-control" value="{{ old('name', $user->name) }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input name="email" class="form-control" value="{{ old('email', $user->email) }}">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="user" {{ ($user->role ?? '') == 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ ($user->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <button class="btn btn-success">Save Changes</button>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
