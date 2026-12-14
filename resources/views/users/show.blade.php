@extends('layouts.master')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* =========================
GLOBAL
========================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Poppins',sans-serif;

    background:
    linear-gradient(rgba(2,6,23,0.82),rgba(2,6,23,0.90)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2070&auto=format&fit=crop');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

    min-height:100vh;
}

/* =========================
PAGE WRAPPER
========================= */

.user-view-page{

    width:100%;

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:40px 20px;
}

/* =========================
CARD
========================= */

.user-view-card{

    width:100%;

    max-width:950px;

    background:
    linear-gradient(
        rgba(3,7,18,0.92),
        rgba(3,7,18,0.96)
    );

    border-radius:30px;

    padding:50px;

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(10px);

    box-shadow:
    0 20px 60px rgba(0,0,0,0.55);
}

/* =========================
TITLE
========================= */

.user-view-title{

    text-align:center;

    color:white;

    font-size:58px;

    font-weight:700;

    margin-bottom:40px;
}

/* =========================
TABLE
========================= */

.custom-table{

    width:100%;

    border-collapse:collapse;

    overflow:hidden;

    border-radius:18px;

    background:rgba(255,255,255,0.04);
}

.custom-table tr{

    border-bottom:1px solid rgba(255,255,255,0.06);
}

.custom-table tr:last-child{

    border-bottom:none;
}

.custom-table th{

    width:35%;

    padding:22px;

    background:
    linear-gradient(90deg,#2563eb,#1d4ed8);

    color:white;

    font-size:15px;

    font-weight:600;

    text-align:left;
}

.custom-table td{

    padding:22px;

    color:#e5e7eb;

    font-size:15px;

    background:rgba(255,255,255,0.03);
}

/* =========================
BUTTON
========================= */

.button-wrap{

    margin-top:35px;

    display:flex;

    justify-content:center;
}

.back-btn{

    text-decoration:none;

    padding:16px 30px;

    border-radius:14px;

    background:
    linear-gradient(90deg,#374151,#1f2937);

    color:white;

    font-size:16px;

    font-weight:600;

    transition:0.3s;
}

.back-btn:hover{

    transform:translateY(-3px);

    color:white;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.35);
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:768px){

    .user-view-card{

        padding:25px 18px;
    }

    .user-view-title{

        font-size:38px;
    }

    .custom-table th,
    .custom-table td{

        padding:15px;

        font-size:14px;
    }

    .custom-table th{

        width:40%;
    }

    .back-btn{

        width:100%;

        text-align:center;
    }
}

</style>

<div class="user-view-page">

    <div class="user-view-card">

        <!-- TITLE -->

        <div class="user-view-title">
            👤 User Details
        </div>

        <!-- TABLE -->

        <table class="custom-table">

            <tr>

                <th>
                    Name
                </th>

                <td>
                    {{ $user->name }}
                </td>

            </tr>

            <tr>

                <th>
                    Email Address
                </th>

                <td>
                    {{ $user->email }}
                </td>

            </tr>

            <tr>

                <th>
                    Password
                </th>

                <td>
                    ••••••••••
                </td>

            </tr>

            <tr>

                <th>
                    User Role
                </th>

                <td>
                    {{ $user->role->title ?? '' }}
                </td>

            </tr>

            <tr>

                <th>
                    Remember Token
                </th>

                <td>
                    {{ $user->remember_token }}
                </td>

            </tr>

        </table>

        <!-- BUTTON -->

        <div class="button-wrap">

            <form action="{{ route('users.index') }}"
                  method="GET">

                <button type="submit"
                        class="back-btn">

                    🔙 Back To Users List

                </button>

            </form>

        </div>

    </div>

</div>

@stop
