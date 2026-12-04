@extends('layouts.master')

@section('title')
    Halaman Register
@endsection

@section('content')

<form action="/register" method="POST">
    @csrf

    @session('success')
        <div class="alert alert-success">
            {{ $value }}
        </div>
    @endsession

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control"
            value="{{ old('name') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
            value="{{ old('email') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation"
            class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">
        Register
    </button>
    <p class="mt-3">
        Sudah memiliki akun? <a href="/login">Login</a>
    </p>
</form>

@endsection
