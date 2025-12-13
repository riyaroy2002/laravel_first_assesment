@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit Employee</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('employees.update', $employee->id) }}" enctype="multipart/form-data">
                        @csrf
                        

                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $employee->name) }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $employee->email) }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone', $employee->phone) }}"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="10-digit phone">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Designation -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Designation</label>
                                <input
                                    type="text"
                                    name="designation"
                                    value="{{ old('designation', $employee->designation) }}"
                                    class="form-control @error('designation') is-invalid @enderror"
                                    placeholder="Job title">
                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Salary -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Salary</label>
                                <input
                                    type="number"
                                    name="salary"
                                    value="{{ old('salary', $employee->salary) }}"
                                    class="form-control @error('salary') is-invalid @enderror"
                                    placeholder="Salary amount">
                                @error('salary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Photo -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Photo</label>
                                <input type="file"
                                       name="photo"
                                       class="form-control @error('photo') is-invalid @enderror">
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if($employee->photo)
                                    <div class="mt-2">
                                        <img src="{{ $employee->photo_url }}"
                                             width="100" height="100"
                                             style="object-fit: cover; border-radius:4px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('index') }}" class="btn btn-outline-secondary me-2">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Update
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
