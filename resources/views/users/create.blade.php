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
    background:rgba(15, 12, 43, 0.95);
    border:1px solid rgba(167, 139, 250, 0.18);
    box-shadow:0 24px 60px rgba(83, 63, 166, 0.35);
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
    border-color:#8b5cf6;
    background:rgba(255,255,255,0.12);
    box-shadow:0 0 22px rgba(139,92,246,0.25);
}

.form-select option{
    background:#0f172a;
    color:white;
}

.btn-wrap{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
    margin-top:18px;
}

.save-btn,
.update-btn{
    width:100%;
    border:none;
    border-radius:14px;
    padding:16px 28px;
    background:linear-gradient(90deg,#7c3aed,#a855f7);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.save-btn:hover,
.update-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(124,58,237,0.35);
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
            👤 Create New User
        </div>

        <!-- FORM -->

        <form action="{{ route('users.store') }}"
              method="POST">

            @csrf

            <!-- NAME -->

            <label class="form-label">
                Full Name *
            </label>

            <input type="text"
                   name="name"
                   class="form-control"
                   placeholder="Enter full name"
                   required>

            <!-- EMAIL -->

            <label class="form-label">
                Email Address *
            </label>

            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Enter email address"
                   required>

            <!-- PASSWORD -->

            <label class="form-label">
                Password *
            </label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter password"
                   required>

            <!-- ROLE -->

            <label class="form-label">
                Select Role *
            </label>

            <select name="role_id"
                    class="form-select"
                    required>

                <option value="">
                    Please select role
                </option>

                @foreach($roles as $key => $role)

                    <option value="{{ $key }}">
                        {{ $role }}
                    </option>

                @endforeach

            </select>

            <!-- BUTTONS -->

            <div class="btn-wrap">

                <button type="submit"
                        class="save-btn">

                    💾 Save User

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
