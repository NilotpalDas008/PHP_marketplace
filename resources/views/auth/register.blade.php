@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('register') }}" class="col-md-5 mx-auto">
    @csrf
    <h3>Register</h3>
    <input name="name" value="{{ old('name') }}" class="form-control mb-2" placeholder="Name" required>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password (min 8)" required>
    <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Confirm password" required>
    <button class="btn btn-dark w-100">Register</button>
</form>
@endsection