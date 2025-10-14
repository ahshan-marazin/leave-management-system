@extends('layout.layout')

@section('content')
<div class="container">
    <h3 class="mb-3">Add New User</h3>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="row">
        <div class="col-md-6 mb-3">
            <label>Name*</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Email*</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Password*</label>
            <input type="password" name="password" class="form-control">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control">
            @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

            <div class="col-md-6 mb-3">
            <label>Role*</label>
            <select name="role" class="form-select">
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>Employee</option>
            </select>
        </div>

        </div>

        <button type="submit" class="btn btn-label-success">Save</button>
        <a href="{{ route('users.index') }}" class="btn btn-label-secondary">Back</a>
    </form>
</div>
@endsection
