@extends('layouts.admin-portal')

@section('title', 'Settings')

@section('admin')

<style>
    .st-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;align-items:start}
    .st-card h3{margin:0 0 4px;font-size:20px;color:#0b2f4d}
    .st-card p.sub{margin:0 0 16px;color:#6b8196;font-size:13px}
    .st-card label{display:block;font-weight:700;font-size:13px;margin:12px 0 6px;color:#0b2f4d}
    .st-card input{width:100%;padding:12px 14px;border:1px solid #dbe6ec;border-radius:10px;font:inherit;font-size:14px;box-sizing:border-box}
    .st-card input:focus{outline:0;border-color:#0e8b99}
    .st-card input[readonly]{background:#f4f8fa;color:#6b8196}
    .st-err{color:#e5484d;font-size:13px;margin:4px 0 0}
    .st-btn{margin-top:18px;padding:12px 26px;border:0;border-radius:10px;background:#0e8b99;color:#fff;font-weight:700;font-size:14px;cursor:pointer;box-shadow:0 6px 14px rgba(14,139,153,.3)}
    .st-btn:hover{background:#0b7a87}
    @media(max-width:900px){.st-grid{grid-template-columns:1fr}}
</style>

@if(session('success'))
    <div class="ad-flash">{{ session('success') }}</div>
@endif

<div class="st-grid">

    <form class="ad-card st-card" method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PATCH')

        <h3>Account</h3>
        <p class="sub">Update your name and email.</p>

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>
        @error('name')<p class="st-err">{{ $message }}</p>@enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
        @error('email')<p class="st-err">{{ $message }}</p>@enderror

        <label>Role</label>
        <input type="text" value="Administrator" readonly>

        <button type="submit" class="st-btn">Save Changes</button>
    </form>

    <form class="ad-card st-card" method="POST" action="{{ route('admin.settings.password') }}">
        @csrf
        @method('PATCH')

        <h3>Change Password</h3>
        <p class="sub">Use at least 6 characters.</p>

        <label>Current password</label>
        <input type="password" name="current_password" required>
        @error('current_password')<p class="st-err">{{ $message }}</p>@enderror

        <label>New password</label>
        <input type="password" name="password" minlength="6" required>
        @error('password')<p class="st-err">{{ $message }}</p>@enderror

        <label>Confirm new password</label>
        <input type="password" name="password_confirmation" minlength="6" required>

        <button type="submit" class="st-btn">Change Password</button>
    </form>

</div>

@endsection