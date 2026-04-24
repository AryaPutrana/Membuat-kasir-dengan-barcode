@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">

        <h3 class="text-center mb-4">Reset Password</h3>

        <form method="POST" action="/reset-password">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <input type="email" name="email" class="form-control mb-3" placeholder="Email">

            <input type="password" name="password" class="form-control mb-3" placeholder="Password baru">

            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Konfirmasi password">

            <button class="btn btn-danger w-100">Reset Password</button>
        </form>

    </div>
</div>

@endsection