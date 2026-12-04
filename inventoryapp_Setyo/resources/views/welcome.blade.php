@extends('layouts.master')
@section('title')
    Selamat Datang!
@endsection

@section('content')
    <h1>SELAMAT DATANG!</h1>
    <h2>
        Terima kasih telah bergabung di Sanberbook,
        {{ $firstname }} {{ $lastname }}.
        Social Media kita bersama!
    </h2>
@endsection