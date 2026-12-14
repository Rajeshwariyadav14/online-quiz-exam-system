@extends('layouts.master')

@section('content')
<div class="auth-container">
    <div class="auth-card" style="text-align: center;">
        <div class="auth-header" style="margin-bottom: 20px;">
            <div class="auth-icon">
                <span style="font-size: 48px;">⚠️</span>
            </div>
            <h2 class="auth-title" style="font-size: 36px; margin-bottom: 10px;">404</h2>
            <p style="color: #ccc; font-size: 16px;">Page Not Found</p>
        </div>

        <p style="color: white; margin-bottom: 30px;">The page you are looking for does not exist or has been moved.</p>

        <a href="{{ url('/') }}" class="btn-submit" style="background-color: #2563eb; width: auto; display: inline-flex; padding: 12px 24px; border-radius: 4px;">
            Return Home
        </a>
    </div>
</div>
@endsection
