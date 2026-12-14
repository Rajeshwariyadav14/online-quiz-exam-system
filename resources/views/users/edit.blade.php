@extends('layouts.master')

@section('content')

<style>

.page-wrapper{
    width:100%;
    min-height:calc(100vh - 80px);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:50px 15px;
}

.page-card{
    width:100%;
    max-width:520px;
    padding:40px 32px;
    border-radius:24px;
    background:rgba(3,7,18,0.92);
    border:1px solid rgba(255,255,255,0.12);
    box-shadow:0 24px 60px rgba(0,0,0,0.45);
}

.page-title{
    text-align:center;
    color:#f8fafc;
    font-size:34px;
    font-weight:700;
    margin-bottom:30px;
    line-height:1.15;
}

.form-label{
    display:block;
    color:#f8fafc;
    font-size:15px;
    font-weight:600;
    margin-bottom:10px;
}

.form-control,
.form-select{
    width:100%;
    min-height:52px;
    padding:14px 16px;
    border-radius:14px;
    border:1px solid rgba(255,255,255,0.15);
    background:rgba(255,255,255,0.08);
    color:#eef2ff;
    font-size:15px;
    margin-bottom:20px;
    outline:none;
    transition:all .25s ease;
}

.form-control::placeholder,
.form-select{
    color:#cbd5e1;
}

.form-control:focus,
.form-select:focus{
    border-color:#2563eb;
    background:rgba(255,255,255,0.10);
    box-shadow:0 0 22px rgba(37,99,235,0.23);
}

.form-select option{
    background:#0f172a;
    color:white;
}

.help-block{
    color:#f87171;
    margin-top:-15px;
    margin-bottom:18px;
    font-size:14px;
}

.btn-wrap{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
    margin-top:18px;
}

.update-btn,
.save-btn{
    width:100%;
    border:none;
    border-radius:14px;
    padding:16px 28px;
    background:linear-gradient(90deg,#2563eb,#06b6d4);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.update-btn:hover,
.save-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(37,99,235,0.35);
}

.back-btn{
    width:100%;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    padding:16px 28px;
    border-radius:14px;
    background:#374151;
    color:white;
    font-size:16px;
    font-weight:600;
    transition:0.3s;
}

.back-btn:hover{
    background:#1f2937;
}

@media(max-width:576px){
    .page-card{
        padding:30px 22px;
    }
    .page-title{
        font-size:28px;
    }
    .btn-wrap{
        flex-direction:column;
    }
}

</style>

<div class="page-wrapper">
    <div class="page-card">

        <!-- TITLE -->

        <div class="page-title">
            ✏️ Edit User
        </div>

        <!-- FORM -->

        <form method="POST"
              action="{{ route('users.update', $user->id) }}">

            @csrf
            @method('PUT')

            <!-- NAME -->

            <label class="form-label">
                Full Name *
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $user->name) }}"
                   class="form-control"
                   placeholder="Enter full name">

            @if ($errors->has('name'))

                <div class="help-block">
                    {{ $errors->first('name') }}
                </div>

            @endif

            <!-- EMAIL -->

            <label class="form-label">
                Email Address *
            </label>

            <input type="email"
                   name="email"
                   value="{{ old('email', $user->email) }}"
                   class="form-control"
                   placeholder="Enter email address">

            @if ($errors->has('email'))

                <div class="help-block">
                    {{ $errors->first('email') }}
                </div>

            @endif

            <!-- PASSWORD -->

            <label class="form-label">
                Password
            </label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter new password">

            @if ($errors->has('password'))

                <div class="help-block">
                    {{ $errors->first('password') }}
                </div>

            @endif

            <!-- ROLE -->

            <label class="form-label">
                Select Role *
            </label>

            <select name="role_id"
                    class="form-select">

                @foreach ($roles as $key => $role)

                    <option value="{{ $key }}"
                        {{ old('role_id', $user->role_id) == $key ? 'selected' : '' }}>

                        {{ $role }}

                    </option>

                @endforeach

            </select>

            @if ($errors->has('role_id'))

                <div class="help-block">
                    {{ $errors->first('role_id') }}
                </div>

            @endif

            <!-- BUTTONS -->

            <div class="btn-wrap">

                <button type="submit"
                        class="update-btn">

                    💾 Update User

                </button>

                <a href="{{ route('users.index') }}"
                   class="back-btn">

                    🔙 Back

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
