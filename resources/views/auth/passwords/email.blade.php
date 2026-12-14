@extends('layouts.master')

@section('content')

<style>
.auth-bg {
    background: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644') no-repeat center;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-card {
    background: rgba(0,0,0,0.6);
    padding: 40px;
    border-radius: 15px;
    color: white;
    width: 400px;
    backdrop-filter: blur(10px);
}

.form-control {
    border-radius: 30px;
}

.btn-custom {
    border-radius: 30px;
}
</style>

<div class="auth-bg">

    <div class="auth-card text-center">
        <h3 class="mb-4">🔑 Reset Password</h3>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3 text-start">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-custom">
                Send Reset Link
            </button>
        </form>

        <div class="mt-3">
            <a href="{{ route('login') }}" class="text-white">
                ← Back to Login
            </a>
        </div>

    </div>

</div>

@endsection
