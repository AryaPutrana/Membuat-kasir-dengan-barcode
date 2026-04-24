@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">

        <h3 class="text-center mb-4">Lupa Password</h3>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/forgot-password">
            @csrf

            <input type="email" name="email" class="form-control mb-3" placeholder="Email">

            <button class="btn btn-warning w-100">Kirim Link Reset</button>
        </form>

    </div>
</div>

@endsection