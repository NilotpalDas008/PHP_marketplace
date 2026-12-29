@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('login') }}" class="col-md-5 mx-auto">
    @csrf
    <h3>Login</h3>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button class="btn btn-dark w-100">Login</button>
</form>
@endsection