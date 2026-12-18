
@extends('layouts.app')

@section('title', 'Login | Bantay Baybay')

@section('content')

<div class="auth-scene">

    <div class="auth-card">

        
        <a class="auth-brand" href="{{ route('home') }}">
            🛡 <b>BANTAY BAYBAY</b>
        </a>

        
        <h2>Welcome Back</h2>
        <p class="muted">Sign in to your account</p>

        
        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        
        @if($errors->any())
            <div class="alert error">
                {{ $errors->first() }}
            </div>
        @endif

        
        <form method="POST" action="{{ route('login.submit') }}">

            @csrf

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autofocus
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            
            <div class="form-between">

                <label class="check">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

                
                <span class="forgot-password">
                    Forgot Password?
                </span>

            </div>

            
            <button class="btn btn-full" type="submit">
                LOG IN
            </button>

        </form>

        
        <p class="auth-bottom">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>

        
        <a class="back-link" href="{{ route('home') }}">
            ← Back to Home
        </a>

    </div>

</div>

@endsection
