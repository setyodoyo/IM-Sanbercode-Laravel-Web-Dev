@extends('layouts.master')

@section('title')
    Halaman Login
@endsection

@section('content')
<form action="/login" method="POST">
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
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
            value="{{ old('email') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Login</button>

    <p class="mt-3">
        Belum memiliki akun? <a href="/register">Register</a>
    </p>
</form>
@endsection