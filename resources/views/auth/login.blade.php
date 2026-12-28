@extends('layout')
@section('content')
<h1 class="h4">Log in</h1>
<form method="post" action="{{ route('login') }}">
    @csrf
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary">Log in</button>
</form>
@endsection
