@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Employees</h3>
    <div>
        <a href="{{ route('salary.report') }}" class="btn btn-info me-2">Salary Report</a>
        <a href="{{ route('employees.create') }}" class="btn btn-success">Add Employee</a>
    </div>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Designation</th>
            <th>Salary</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($employees as $emp)
            <tr>
                <td>
                    @if($emp->photo)
                        <img src="{{ asset('storage/employees/' . $emp->photo) }}"
                             width="60" height="60" style="object-fit: cover; border-radius:4px;">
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
                  @auth
                     @if (auth()->user()->is_admin)
                         <td>
                    <a href="/employees/{{ $e->id }}/edit" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="/employees/{{ $e->id }}/delete"
                       onclick="return confirm('Are you sure?')"
                       class="btn btn-danger btn-sm">
                        Delete
                    </a>
                </td>
                     @endif
                 @endauth
                    <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-primary btn-sm">Edit</a>

                    <form action="{{ route('employees.destroy', $emp->id) }}"
                          method="POST"
                          style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">No employees found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $employees->links() }}
</div>

@endsection
