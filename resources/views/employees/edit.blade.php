@extends('layouts.app')
@section('content')
<h3>Edit Employee</h3>
<form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="mb-3"><label>Name</label><input name="name" value="{{ old('name', $employee->name) }}" class="form-control">@error('name')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Email</label><input name="email" value="{{ old('email', $employee->email) }}" class="form-control">@error('email')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Phone</label><input name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control">@error('phone')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Designation</label><input name="designation" value="{{ old('designation', $employee->designation) }}" class="form-control">@error('designation')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Salary</label><input name="salary" value="{{ old('salary', $employee->salary) }}" class="form-control">@error('salary')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Photo</label><input type="file" name="photo" class="form-control">@if($employee->photo)<div class="mt-2"><img src="{{ asset('storage/employees/' . $employee->photo) }}" width="80"></div>@endif</div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
