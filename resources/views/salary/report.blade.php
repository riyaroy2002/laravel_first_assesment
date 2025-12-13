@extends('layouts.app')
@section('content')

    <div class="container">

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Salary Report</h4>
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="text-muted">Total Salary</h6>
                            <h4 class="fw-bold">₹ {{ number_format($total, 2) }}</h4>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="text-muted">Average Salary</h6>
                            <h4 class="fw-bold">₹ {{ number_format($average, 2) }}</h4>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="text-muted">Filter Threshold</h6>
                            <h4 class="fw-bold">₹ {{ number_format($threshold, 2) }}</h4>
                        </div>
                    </div>
                </div>

                <hr>

                <h5 class="mb-3">Employees With Salary Above ₹{{ number_format($threshold, 2) }}</h5>

                @if($filtered->count() > 0)
                    <ul class="list-group mb-4">
                        @foreach($filtered as $e)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $e->name }}</span>
                                <strong>₹ {{ number_format($e->salary, 2) }}</strong>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No employees above the threshold.</p>
                @endif

                <h5 class="mt-4">Employee Names</h5>
                <p class="fw-semibold">{{ $names->join(', ') }}</p>

            </div>
        </div>
         <a href="{{ route('index') }}" class="btn btn-outline-secondary me-2">
            Back
        </a>
    </div>

@endsection