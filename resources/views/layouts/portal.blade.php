
@extends('layouts.app')

@section('content')

@auth

@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';
@endphp

<div class="portal">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- BRAND -->
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('dashboard') }}"
           class="side-brand">

            <span>🌊</span>
            <b>BANTAY BAYBAY</b>
            <small>Coastal Reporting System</small>

        </a>

        <div class="side-label">MAIN MENU</div>

        @if($isAdmin)

            <!-- ADMIN MENU -->

            <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                ▦ <span>Dashboard</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.map') ? 'active' : '' }}"
               href="{{ route('admin.map') }}">
                ⌖ <span>Map Dashboard</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.alerts*') ? 'active' : '' }}"
               href="{{ route('admin.alerts') }}">
                ⚠ <span>Coastal Alerts</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"
               href="{{ route('admin.users') }}">
                ♙ <span>User Management</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}"
               href="{{ route('admin.analytics') }}">
                ▥ <span>Analytics & Reports</span>
            </a>

        @else

            <!-- RESIDENT MENU -->

            <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               href="{{ route('dashboard') }}">
                ▦ <span>Dashboard</span>
            </a>

            <a class="side-link {{ request()->routeIs('reports.create') ? 'active' : '' }}"
               href="{{ route('reports.create') }}">
                ⚠ <span>Report Incident</span>
            </a>

            <a class="side-link {{ request()->routeIs('reports.index') ? 'active' : '' }}"
               href="{{ route('reports.index') }}">
                ▤ <span>My Reports</span>
            </a>

            <!-- COASTAL ALERTS -->

            <a class="side-link {{ request()->is('alerts*') ? 'active' : '' }}"
               href="{{ route('alerts.index') }}">
                ⚠ <span>Coastal Alerts</span>
            </a>

            <!-- NOTIFICATIONS -->

            <a class="side-link {{ request()->is('notifications*') ? 'active' : '' }}"
               href="{{ route('notifications.index') }}">
                ♧ <span>Notifications</span>
            </a>

            <!-- PROFILE -->

            <a class="side-link {{ request()->is('profile*') ? 'active' : '' }}"
               href="{{ route('profile') }}">
                ♙ <span>Profile</span>
            </a>

        @endif

        <!-- LOGOUT -->
        <div class="side-bottom">

            <form method="POST"
                  action="{{ $isAdmin ? route('admin.logout') : route('logout') }}">

                @csrf

                <button class="side-link logout" type="submit">
                    ⇥ <span>Logout</span>
                </button>

            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="portal-main">

        <!-- TOP BAR -->
        <header class="topbar">

            <button class="mobile-menu" type="button" data-menu>
                ☰
            </button>

            <div class="top-search">
                <input
                    placeholder="Search..."
                    aria-label="Search"
                >
            </div>

            <!-- USER PROFILE -->
            <div class="profile">

                <span class="avatar">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </span>

                <span>
                    <b>{{ $user->name }}</b>

                    <small>
                        {{ $isAdmin ? 'Administrator' : 'Resident' }}
                    </small>
                </span>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="page-content">
            @yield('page')
        </main>

    </div>

</div>

@else

<!-- PUBLIC PAGE -->
<main class="public-page">
    @yield('page')
</main>

@endauth

@endsection
