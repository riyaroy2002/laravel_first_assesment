@extends('layouts.app')
@section('content')
<h3>Add Employee</h3>
<form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3"><label>Name</label><input name="name" value="{{ old('name') }}" class="form-control">@error('name')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Email</label><input name="email" value="{{ old('email') }}" class="form-control">@error('email')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Phone</label><input name="phone" value="{{ old('phone') }}" class="form-control">@error('phone')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Designation</label><input name="designation" value="{{ old('designation') }}" class="form-control">@error('designation')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Salary</label><input name="salary" value="{{ old('salary') }}" class="form-control">@error('salary')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <div class="mb-3"><label>Photo</label><input type="file" name="photo" class="form-control">@error('photo')<div class="text-danger">{{ $message }}</div>@enderror</div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
