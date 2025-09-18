@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card p-4 shadow mb-4">
        <h4>Selamat datang, {{ Auth::user()->name }}</h4>
        <p>Role Anda: <span class="fw-bold">{{ Auth::user()->role }}</span></p>
    </div>

    <div class="row">
        {{-- Menu Siswa --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('students.index') }}" class="btn btn-success w-100">
                📚 Kelola Siswa
            </a>
        </div>

        {{-- Menu Daftar Siswa per Kelas --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('students.byClass') }}" class="btn btn-outline-success w-100">
                🏷️ Daftar Siswa per Kelas
            </a>
        </div>

        {{-- Menu Teachers --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('teachers.index') }}" class="btn btn-info w-100">
                👨‍🏫 Kelola Guru
            </a>
        </div>

        {{-- Menu Homerooms --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('homerooms.index') }}" class="btn btn-warning w-100">
                🏫 Kelola Wali Kelas
            </a>
        </div>

        {{-- Menu Classes --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('classes.index') }}" class="btn btn-primary w-100">
                🏷️ Kelola Kelas
            </a>
        </div>

        {{-- Menu Groups --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('groups.index') }}" class="btn btn-secondary w-100">
                👥 Kelola Kelompok
            </a>
        </div>

        {{-- Menu Grades --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('grades.index') }}" class="btn btn-dark w-100">
                📊 Kelola Nilai
            </a>
        </div>

        {{-- Logout --}}
        <div class="col-md-3 mb-3">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                class="btn btn-danger w-100">
                🚪 Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
@endsection
