@extends('layout')
@section('content')
<h1 class="h4">Register</h1>
<form method="post" action="{{ route('register') }}">
    @csrf
    <input class="form-control mb-2" type="text" name="name" placeholder="Name" required>
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password (8+ characters)" required>
    <input class="form-control mb-2" type="password" name="password_confirmation" placeholder="Confirm password" required>
    <button class="btn btn-primary">Create account</button>
</form>
@endsection
