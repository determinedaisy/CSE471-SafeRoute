
@extends('layouts.app')

@section('title', 'SafeRoute | Home')

@push('styles')
<style>
    .welcome {
        background: white;
        padding: 45px;
        border-radius: 12px;
        max-width: 750px;
        margin: 35px auto;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        text-align: center;
    }

    .welcome h2 {
        color: #087f83;
        margin-bottom: 15px;
    }

    .welcome p {
        color: #555;
        line-height: 1.7;
    }

    .primary-btn {
        display: inline-block;
        background: #087f83;
        color: white;
        padding: 12px 24px;
        border-radius: 7px;
        text-decoration: none;
        margin-top: 15px;
        border: none;
    }

    .primary-btn:hover {
        background: #066669;
    }
</style>
@endpush

@section('content')

<div class="welcome">

    @auth
        <h2>Welcome to SafeRoute, {{ Auth::user()->name }}!</h2>

        <p>Your journey, your safety.</p>

        <p>You are successfully logged in.</p>

        <p>
            Account type:
            {{ ucfirst(Auth::user()->role) }}
        </p>

        <a href="{{ route('dashboard') }}" class="primary-btn">
            Go to Dashboard
        </a>

    @else
        <h2>Welcome to SafeRoute!</h2>

        <p>Your journey, your safety.</p>

        <p>
            Discover a safer and smarter way to plan your journeys.
            Join SafeRoute and make your travel experience safer.
        </p>

        <a href="{{ route('register') }}" class="primary-btn">
            Get Started
        </a>
    @endauth

</div>

@endsection
