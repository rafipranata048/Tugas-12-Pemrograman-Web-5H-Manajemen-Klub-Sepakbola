
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="topbar">
        <div>
            <h2>Dashboard</h2>
            <p>Selamat datang di Football Club Management System</p>
        </div>

        <div class="admin">
            Administrator
        </div>
    </div>

    <div class="stats">

        <div class="stat-card">
            <h3>Total Klub</h3>
            <h1>{{ $totalKlub }}</h1>
        </div>

        <div class="stat-card">
            <h3>Total Pemain</h3>
            <h1>{{ $totalPemain }}</h1>
        </div>

        <div class="stat-card">
            <h3>Total Pelatih</h3>
            <h1>{{ $totalPelatih }}</h1>
        </div>

    </div>

    <div class="content-card">
        <h2>Football Club Management System</h2>

        <p>
            Sistem informasi manajemen klub sepak bola
            yang digunakan untuk mengelola data klub,
            pemain, dan pelatih secara terintegrasi.
        </p>
    </div>

@endsection
