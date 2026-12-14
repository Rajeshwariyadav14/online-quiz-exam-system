@extends('layouts.master')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </div>
            <h2 class="auth-title">Login to Quiz System</h2>
        </div>

        @if ($errors->any())
            <div style="color: #ef4444; font-size: 13px; margin-bottom: 20px; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="form-check">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me" style="font-size: 13px;">Remember Me</label>
            </div>

            <button type="submit" class="btn-submit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                Login
            </button>

            <div class="auth-links">
                <div style="margin-bottom: 12px;">
                    <a href="{{ route('password.request') }}">Forgot Password?</a>
                </div>
                <div>
                    Don't have an account? <a href="{{ route('register') }}" class="text-yellow">Register</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
