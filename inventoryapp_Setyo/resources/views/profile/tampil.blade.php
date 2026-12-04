@extends('layouts.master')

@section('title')
    Halaman Profile
@endsection

@section('content')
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

<div class="card">
    <div class="card-body">
        <h4>Informasi Pengguna</h4>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control"
                value="{{ $user->name }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control"
                value="{{ $user->email }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <input type="text" class="form-control"
                value="{{ $user->role === 'admin' ? 'Administrator' : 'Staff' }}"
                readonly>
        </div>

        <hr>

        <h4>{{ $profile ? 'Edit Profile' : 'Lengkapi Profile' }}</h4>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control"
                    value="{{ old('age', $profile->age ?? '') }}"
                    min="1" max="120">
            </div>

            <div class="mb-3">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control"
                    rows="5">{{ old('bio', $profile->bio ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Profile
            </button>

            <a href="/" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection