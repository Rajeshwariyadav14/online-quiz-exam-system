@extends('layouts.master')
@section('content')
<div class="page-title text-center">⚙️ Settings</div>

<div class="panel" style="max-width: 600px;">
    <div class="panel-heading" style="background: linear-gradient(90deg, #4f46e5, #4338ca) !important; text-align: center;">Profile Information</div>
    <div class="panel-body">
        @if(session('success'))
            <div style="background: rgba(34, 197, 94, 0.2); border-left: 4px solid #22c55e; padding: 15px; margin-bottom: 20px; border-radius: 4px; color: #fff;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.2); border-left: 4px solid #ef4444; padding: 15px; margin-bottom: 20px; border-radius: 4px; color: #fff;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('settings.store') }}">
            @csrf
            <div style="margin-bottom: 20px;">
                <label class="control-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label class="control-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label class="control-label">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div style="margin-bottom: 30px;">
                <label class="control-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn-success" style="width: 100%; padding: 12px !important; font-size: 16px;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div style="text-align: center; padding-bottom: 40px;">
    <a href="{{ route('dashboard') }}" class="btn-default" style="display: inline-block;">Back to Dashboard</a>
</div>
@endsection
