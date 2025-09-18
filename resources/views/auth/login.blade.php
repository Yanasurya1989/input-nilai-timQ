@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="card shadow-lg p-4" style="width: 380px;">
        <div class="card-header text-center bg-primary text-white">
            <h4>Login</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>
            <p class="mt-3 text-center text-dark">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-primary fw-bold">Register</a>
            </p>
        </div>
    </div>
@endsection
