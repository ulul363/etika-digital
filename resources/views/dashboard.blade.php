@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="dashboard-container">

        <div class="dashboard-card welcome">
            <h3>Selamat Datang 🎉</h3>
            <p>Halo <b>{{ auth()->user()->name }}</b> 👋</p>
            <p>Role Anda: <span class="badge-role">{{ auth()->user()->role }}</span></p>
        </div>

    </div>

@endsection