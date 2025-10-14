@extends('layout.layout')
@section('content')
<div class="content container-fluid">

    @if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            toastr.success('{{ session('success ') }}', 'Success');
        });
    </script>
    @endif

    <div class="page-header mt-5">
        <div class="row">
            <div class="col">
                <h3 class="page-title">Leave Requests</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Leave Requests</li>
                </ul>
            </div>
            @if(Auth::user()->role !== 'admin')
            <div class="col-auto float-end ms-auto">
                <a href="{{ route('leave-requests.create') }}" class="btn btn-label-primary"><i class="fa-solid fa-plus me-1"></i> Request
                    Leave</a>
            </div>
            @endif
        </div>
    </div>

    @if(Auth::user()->role === 'admin')
    <div class="row mb-3">
        <div class="col-md-4">
            <form method="GET" action="{{ route('leave-requests.index') }}">
                <div class="input-group">
                    <select name="employee_id" class="form-select select2" onchange="this.form.submit()">
                        <option value="">-- Selected All Employees --</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}"
                            {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-sm-12">
            <div class="card comman-shadow">
                <div class="card-header">
                    <h5 class="card-title mt-0">Leave Records</h5>
                </div>
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-ajax table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    @if(Auth::user()->role === 'admin')
                                    <th>Employee</th>
                                    @endif
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    @if(Auth::user()->role === 'admin')
                                    <th>Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leaves as $leave)
                                <tr>
                                    <td>{{ $leave->id }}</td>
                                    @if(Auth::user()->role === 'admin')
                                    <td>{{ $leave->user->name }}</td>
                                    @endif
                                    <td>{{ $leave->start_date }}</td>
                                    <td>{{ $leave->end_date ?? 'N/A' }}</td>
                                    <td>{{ $leave->reason }}</td>
                                    <td>
                                        @if($leave->status === 'Pending')
                                        <span class="badge rounded-pill btn-label-warning">{{ $leave->status }}</span>
                                        @elseif($leave->status === 'Approved')
                                        <span class="badge rounded-pill btn-label-success">{{ $leave->status }}</span>
                                        @else
                                        <span class="badge rounded-pill btn-label-danger">{{ $leave->status }}</span>
                                        @endif
                                    </td>
                                    @if(Auth::user()->role === 'admin')
                                    <td>
                                        @if($leave->status === 'Pending')
                                        <form action="{{ route('leave-requests.approve', $leave) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn rounded-pill btn-label-success btn-sm">Approve</button>
                                        </form>
                                        <form action="{{ route('leave-requests.reject', $leave) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn rounded-pill btn-label-warning btn-sm">Reject</button>
                                        </form>
                                        @endif
                                        <form id="deleteLeave-{{ $leave->id }}"
                                            action="{{ route('leave-requests.destroy', $leave) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete({{ $leave->id }})"
                                                class="btn rounded-pill btn-label-danger btn-sm">Delete</button>
                                        </form>

                                    </td>
                                    @endif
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
                document.getElementById('deleteLeave-' + id).submit();
            }
        });
    }
</script>

@endsection