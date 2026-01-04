@extends('layouts.app')

@section('content')
<div class="dashboard-container">

    {{-- Topbar --}}
    <div class="topbar-right">
        <span class="username">{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </div>

    {{-- Welcome --}}
    <div class="dashboard-card welcome">
        <h3>
            Selamat Datang, {{ auth()->user()->name }} 🎉
        </h3>
        <p>
            Role:
            <strong>{{ auth()->user()->role }}</strong>
        </p>
    </div>

    {{-- Role Based Content --}}
    @if(auth()->user()->role === 'admin')
        @include('dashboard.partials.admin')
    @elseif(auth()->user()->role === 'konsultan')
        @include('dashboard.partials.konsultan')
    @else
        @include('dashboard.partials.user')
    @endif

</div>
@endsection
