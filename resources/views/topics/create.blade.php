@extends('layouts.master')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* =========================
BODY BACKGROUND
========================= */

body{

    margin:0;
    padding:0;

    font-family:'Poppins',sans-serif;

    background: linear-gradient(180deg, #070b18 0%, #111827 100%);

    min-height:100vh;
}

/* =========================
MAIN CONTAINER
========================= */

.quiz-wrapper{

    width:100%;

    padding:50px 20px;
}

/* =========================
GLASS CARD
========================= */

.glass-card{

    width:100%;

    max-width:900px;

    margin:auto;

    padding:50px;

    border-radius:30px;

    background:
    linear-gradient(
        135deg,
        rgba(15,23,42,0.96),
        rgba(30,41,59,0.95)
    );

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(12px);

    box-shadow:
    0 20px 60px rgba(0,0,0,0.55);
}

/* =========================
HEADING
========================= */

.page-title{

    color:white;

    font-size:50px;

    font-weight:700;

    margin-bottom:40px;

    text-align:center;
}

/* =========================
LABELS
========================= */

.form-label{

    color:white;

    font-size:17px;

    font-weight:600;

    margin-bottom:12px;

    display:block;
}

/* =========================
INPUTS
========================= */

.form-control{

    width:100%;

    padding:18px 20px;

    border-radius:16px;

    border:1px solid rgba(255,255,255,0.10);

    background:rgba(255,255,255,0.06);

    color:white;

    font-size:16px;

    outline:none;

    box-shadow:none;

    transition:0.3s;

    margin-bottom:28px;
}

.form-control::placeholder{

    color:#cbd5e1;
}

.form-control:focus{

    border-color:#a855f7;

    background:rgba(255,255,255,0.10);

    box-shadow:
    0 0 18px rgba(168,85,247,0.30);
}

/* =========================
TEXTAREA
========================= */

textarea.form-control{

    resize:none;
}

/* =========================
BUTTON
========================= */

.main-btn{

    border:none;

    padding:16px 35px;

    border-radius:16px;

    background:
    linear-gradient(
        90deg,
        #7c3aed,
        #9333ea
    );

    color:white;

    font-size:17px;

    font-weight:600;

    transition:0.3s;
}

.main-btn:hover{

    transform:translateY(-3px);

    box-shadow:
    0 12px 25px rgba(124,58,237,0.35);
}

/* =========================
ERROR ALERT
========================= */

.alert-danger{

    background:rgba(239,68,68,0.18);

    border:1px solid rgba(239,68,68,0.35);

    color:white;

    border-radius:16px;

    padding:18px;

    margin-bottom:30px;
}

.alert-danger ul{

    margin:0;
    padding-left:20px;
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:768px){

    .quiz-wrapper{

        padding:20px;
    }

    .glass-card{

        padding:30px 22px;
    }

    .page-title{

        font-size:34px;
    }

    .main-btn{

        width:100%;
    }
}

</style>

<div class="quiz-wrapper">

    <div class="glass-card">

        <!-- HEADING -->

        <div class="page-title">

            📝 Create New Quiz

        </div>

        <!-- ERRORS -->

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- FORM -->

        <form method="POST"
              action="{{ route('tests.store') }}">

            @csrf

            <!-- QUIZ TITLE -->

            <label class="form-label">

                Quiz Title *

            </label>

            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}"
                   placeholder="Enter quiz title">

            <!-- QUIZ DESCRIPTION -->

            <label class="form-label">

                Quiz Description *

            </label>

            <textarea name="description"
                      rows="6"
                      class="form-control"
                      placeholder="Enter quiz description">{{ old('description') }}</textarea>

            <!-- QUIZ DURATION -->

            <label class="form-label">

                Quiz Duration (Minutes) *

            </label>

            <input type="number"
                   name="duration"
                   class="form-control"
                   value="{{ old('duration') }}"
                   placeholder="Enter duration in minutes">

            <!-- BUTTON -->

            <button type="submit"
                    class="main-btn">

                💾 Save Quiz

            </button>

        </form>

    </div>

</div>

@endsection
