@extends('admin-layout')

@section('title', 'Dashboard')

@section('content')
    <section class="card admin-panel">
        <h1>Dashboard</h1>
        <p>Selamat datang, {{ auth()->user()->name }}.</p>
    </section>
@endsection
