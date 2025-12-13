@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Employees</h3>

        <div class="d-flex gap-2">
            @can('create', App\Models\Employee::class)
                <a href="{{ route('employees.create') }}" class="btn btn-success">
                    Add Employee
                </a>
                <a href="{{ route('salary-report') }}" class="btn btn-info">
                    Report
                </a>
                @endcan

        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Designation</th>
                        <th>Salary</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>
                                @if($emp->photo)
                                    <img src="{{ $emp->photo_url }}"
                                        width="60" height="60"
                                        style="object-fit: cover; border-radius:4px;">
                                @else
                                    <span class="text-muted">No Photo</span>
                                @endif
                            </td>

                            <td>{{ $emp->name }}</td>
                            <td>{{ $emp->email }}</td>
                            <td>{{ $emp->phone }}</td>
                            <td>{{ $emp->designation }}</td>
                            <td>{{ number_format($emp->salary, 2) }}</td>

                            <td>
                                @can('update',$emp)
                                    <a href="{{ route('employees.edit', $emp->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                @endcan

                                @can('delete',$emp)
                                    <form action="{{ route('employees.delete',$emp->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        
                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No employees found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <div class="mt-3">
        {{ $employees->links() }}
    </div>

</div>
@endsection
