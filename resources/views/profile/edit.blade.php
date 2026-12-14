@extends('layouts.master')

@section('content')
<style>
    /* Premium Profile Styles specific overrides for nested Laravel Breeze partials */
    
    .profile-card h2 { color: white !important; font-size: 22px !important; font-weight: 700; margin-bottom: 10px; }
    .profile-card p { color: var(--text-muted) !important; font-size:15px !important; margin-bottom:20px !important; }
    .profile-card label { color: var(--text-muted) !important; font-weight: 500; margin-bottom: 8px; display: block; font-size:14px; }
    .profile-card input[type="text"],
    .profile-card input[type="email"],
    .profile-card input[type="password"] {
        width: 100% !important;
        max-width: 100% !important;
        padding: 12px 18px !important;
        background: rgba(0,0,0,0.2) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 12px !important;
        color: white !important;
        margin-bottom: 20px !important;
        transition: 0.3s;
    }
    .profile-card input:focus {
        outline: none !important;
        border-color: var(--color-primary) !important;
        box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.25) !important;
        background: rgba(0,0,0,0.4) !important;
    }
    
    /* Button Overrides */
    .profile-card button, .profile-card input[type="submit"] {
        background: var(--color-primary-gradient) !important;
        color: white !important;
        padding: 12px 25px !important;
        border-radius: 12px !important;
        font-weight: 600 !important;
        border: none !important;
        cursor: pointer;
        transition: 0.3s;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4) !important;
    }
    .profile-card button:hover, .profile-card input[type="submit"]:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 8px 25px rgba(124, 58, 237, 0.6) !important; 
    }
    
    .profile-card .bg-red-600, .profile-card button[x-on\:click*="confirmingUserDeletion"], .profile-card button[wire\:click*="confirmUserDeletion"] {
        background: linear-gradient(135deg, #ef4444, #b91c1c) !important;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4) !important;
    }
    .profile-card .bg-red-600:hover, .profile-card button[x-on\:click*="confirmingUserDeletion"]:hover { 
        background: #dc2626 !important; 
        box-shadow: 0 8px 25px rgba(239, 68, 68, 0.6) !important; 
    }
    
    /* Hide some breeze default utility classes */
    .profile-card .bg-white { background: transparent !important; box-shadow: none !important; }
    .profile-card .text-gray-800 { color: white !important; }
    .profile-card .text-gray-600 { color: var(--text-muted) !important; }
    .profile-card .border-gray-300 { border-color: var(--border-color) !important; }
    .profile-card .max-w-xl { max-width: 100% !important; width: 100%; }
</style>

<div class="dashboard-grid" style="max-width: 900px;">
    
    <div class="title-box" style="text-align: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin-bottom: 10px;">
            👤 My Profile
        </h1>
        <p style="color: var(--text-muted); font-size: 18px;">
            Manage your account settings and preferences.
        </p>
    </div>

    <div class="dashboard-panel profile-card">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="dashboard-panel profile-card">
        @include('profile.partials.update-password-form')
    </div>

    <div class="dashboard-panel profile-card" style="border-color: rgba(239, 68, 68, 0.2); box-shadow: inset 0 0 20px rgba(239,68,68,0.05);">
        @include('profile.partials.delete-user-form')
    </div>

</div>
@endsection
