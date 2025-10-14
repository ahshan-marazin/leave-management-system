@extends('layout.layout')
@section('content')
<div class="content container-fluid">

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                toastr.success('{{ session('success') }}', 'Success');
            });
        </script>
    @endif

    <div class="page-header">
        <div class="row">
            <div class="col">
                <h3 class="page-title">User Records</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">User Records</li>
                </ul>
            </div>
            <div class="col-auto float-end mt-5">
                <a href="{{ route('users.create') }}" class="btn  btn-label-primary">  <i class="fa-solid fa-plus me-1"></i>Add User</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card comman-shadow">
                <div class="card-header">
                    <h5 class="card-title mb-0">User Records</h5>
                </div>
                <div class="card-body">
                       <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-ajax table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role }}</td>
                                        <td>
                                            <a href="{{ route('users.edit', $user) }}" class="btn rounded-pill btn-label-primary btn-sm"> <i class="fa-solid fa-pencil me-1"></i> Edit</a>
                                            <form id="deleteUser-{{ $user->id }}" action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete({{ $user->id }})" class="btn rounded-pill btn-label-danger btn-sm"> <i class="fa-solid fa-trash me-1"></i> Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteUser-'+id).submit();
        }
    });
}
</script>
@endsection
