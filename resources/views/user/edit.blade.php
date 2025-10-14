@extends('layout.layout')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit User</h3>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf @method('PUT')

         <div class="row">
        <div class="col-md-6 mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>New Password (optional)</label>
            <input type="password" name="password" class="form-control">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control">
            @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

       <div class="col-md-6 mb-3">
        <label>Role</label>
        <select name="role" class="form-select">
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="employee" {{ $user->role == 'employee' ? 'selected' : '' }}>Employee</option>
        </select>
    </div>

        </div>

         <button type="submit" class="btn btn-label-success">Save</button>
        <a href="{{ route('users.index') }}" class="btn btn-label-secondary">Back</a>
    </form>
</div>
@endsection
