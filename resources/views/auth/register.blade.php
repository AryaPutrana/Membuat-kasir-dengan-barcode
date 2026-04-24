@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">

        <h3 class="text-center mb-4">Register</h3>

        <form method="POST" action="/register">
            @csrf

            <input type="text" name="name" class="form-control mb-3" placeholder="Nama">

            <input type="email" name="email" class="form-control mb-3" placeholder="Email">

            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button class="btn btn-success w-100">Register</button>
        </form>

        <div class="text-center mt-3">
            <a href="/login">Sudah punya akun? Login</a>
        </div>

    </div>
</div>

@endsection