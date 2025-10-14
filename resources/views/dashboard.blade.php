@extends('layout.layout')
@section('content')

<div class="container-fluid flex-grow-1 container-p-y">

    <section id="landingFunFacts" class="section-py landing-fun-facts">
        <div class="container">
            <div class="row gy-6">


                @if(Auth::user()->role === 'admin')
                <!-- Admin Dropdown to filter by employee -->
                <div class="col-12 mb-4">
                    <form method="GET" action="{{ route('dashboard') }}">
                        <div class="input-group">
                            <select name="employee_id" class="form-select">
                                <option value="">-- Select Employee --</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </form>
                </div>
                @endif

                <!-- Approved Leaves -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card border border-success shadow h-100">
                        <div class="card-body text-center">
                            <img src="../../assets/img/front-pages/icons/user-success.png" alt="departments" class="mb-4" />
                            <h3 class="mb-0">{{ $totalApproved }}</h3>
                            <p class="fw-medium mb-0">
                                Approved<br />Leaves
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Rejected Leaves -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card border border-danger shadow h-100">
                        <div class="card-body text-center">
                           <img src="../../assets/img/front-pages/icons/user-success.png" alt="departments" class="mb-4" />
                            <h3 class="mb-0">{{ $totalRejected }}</h3>
                            <p class="fw-medium mb-0">
                                Rejected<br />Leaves
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Pending Leaves -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card border border-warning shadow h-100">
                        <div class="card-body text-center">
                        <img src="../../assets/img/front-pages/icons/user-success.png" alt="departments" class="mb-4" />
                            <h3 class="mb-0">{{ $totalPending }}</h3>
                            <p class="fw-medium mb-0">
                                Pending<br />Leaves
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

@endsection
