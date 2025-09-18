@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <div class="auth-card card shadow-lg p-4" style="width: 420px;">
        <div class="card-header text-center bg-success text-white">
            <h4>Register</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-select" required>
                        <option value="Admin">Admin</option>
                        <option value="Guru">Guru</option>
                        <option value="Siswa">Siswa</option>
                    </select>
                </div>
                <button class="btn btn-success w-100">Register</button>
            </form>
            <p class="mt-3 text-center text-dark">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-warning">Login</a>
            </p>
        </div>
    </div>
@endsection
