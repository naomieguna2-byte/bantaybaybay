@extends('layouts.app')
@section('title','Register | Bantay Baybay')
@section('content')
<div class="auth-scene"><div class="auth-card"><a class="auth-brand" href="{{ route('home') }}">🛡<b>BANTAY BAYBAY</b></a><h2>Create Account</h2><p class="muted">Join us in protecting our coasts</p>
@if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('register.submit') }}">@csrf
<label>Full Name</label><input name="name" value="{{ old('name') }}" placeholder="Enter your full name" required>
<label>Email Address</label><input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
<label>Password</label><input type="password" name="password" placeholder="Create a password" required>
<label>Confirm Password</label><input type="password" name="password_confirmation" placeholder="Confirm your password" required>
<button class="btn btn-full" type="submit">CREATE ACCOUNT</button></form><p class="auth-bottom">Already have an account? <a href="{{ route('login') }}">Log In</a></p><a class="back-link" href="{{ route('home') }}">← Back to Home</a></div></div>
@endsection
