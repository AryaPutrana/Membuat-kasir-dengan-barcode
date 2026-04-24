@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">

        <h3 class="text-center mb-4">Login</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <input type="email" name="email" class="form-control mb-3" placeholder="Email">

            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button class="btn btn-primary w-100">Login</button>
        </form>

        <div class="text-center mt-3">
            <a href="/forgot-password">Lupa Password?</a><br>
            <a href="/register">Belum punya akun? Register</a>
        </div>

    </div>
</div>

@endsection