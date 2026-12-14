@extends('layouts.master')

@section('content')

<style>

html,
body{
    min-height:100%;
    margin:0;
    padding:0;
}

body{
    background:
    linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat fixed;
    color:#fff;
}



/* CARD */

.instructions-card{

    width:100%;

    max-width:1000px;

    margin:0 auto;

    background:rgba(10,15,25,0.96);

    backdrop-filter:blur(12px);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:25px;

    padding:45px;

    color:white;

    box-shadow:none;

}


/* TITLE */

.quiz-title{

    text-align:center;

    font-size:42px;

    font-weight:bold;

    margin-bottom:15px;
}


/* DESCRIPTION */

.quiz-description{

    text-align:center;

    color:#d1d5db;

    font-size:18px;

    margin-bottom:35px;
}


/* INFO GRID */

.info-grid{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:20px;

    margin-bottom:35px;
}


/* INFO BOX */

.info-box{

    background:rgba(255,255,255,0.08);

    border-radius:18px;

    padding:25px;

    text-align:center;
}

.info-box h2{

    font-size:35px;

    margin-bottom:10px;

    color:#38bdf8;
}

.info-box p{

    color:#d1d5db;

    font-size:16px;
}


/* RULES */

.rules-box{

    background:rgba(255,255,255,0.06);

    border-radius:20px;

    padding:30px;

    margin-bottom:35px;
}

.rules-title{

    font-size:28px;

    margin-bottom:20px;

    color:#facc15;
}

.rules-list{

    padding-left:20px;
}

.rules-list li{

    margin-bottom:15px;

    font-size:17px;

    line-height:1.7;

    color:#e5e7eb;
}


/* BUTTON GROUP */

.btn-group-custom{

    display:flex;

    gap:20px;

    justify-content:center;

    flex-wrap:wrap;
}


/* BACK BUTTON */

.back-btn{

    background:#374151;

    color:white;

    padding:14px 35px;

    border-radius:50px;

    text-decoration:none;

    font-size:18px;

    font-weight:bold;

    transition:0.3s;
}

.back-btn:hover{

    background:#4b5563;

    color:white;
}


/* START BUTTON */

.start-btn{

    background:linear-gradient(135deg,#06b6d4,#2563eb);

    color:white;

    padding:14px 40px;

    border-radius:50px;

    text-decoration:none;

    font-size:20px;

    font-weight:bold;

    transition:0.4s;
}

.start-btn:hover{

    transform:scale(1.03);

    box-shadow:none;

    color:white;
}


/* MOBILE */

@media(max-width:768px){

    .info-grid{

        grid-template-columns:1fr;
    }

    .quiz-title{

        font-size:32px;
    }

    .instructions-card{

        padding:25px;
    }
}

</style>


<div class="instructions-wrapper">

    <div class="instructions-card">

        <!-- TITLE -->

        <h1 class="quiz-title">

            📝 {{ $test->title }}

        </h1>


        <!-- DESCRIPTION -->

        <p class="quiz-description">

            {{ $test->description }}

        </p>


        <!-- QUIZ INFO -->

        <div class="info-grid">

            <div class="info-box">

                <h2>

                    {{ $test->questions->count() }}

                </h2>

                <p>

                    Total Questions

                </p>

            </div>


            <div class="info-box">

                <h2>

                    {{ $test->duration ?? 30 }}

                </h2>

                <p>

                    Minutes Duration

                </p>

            </div>


            <div class="info-box">

                <h2>

                    1

                </h2>

                <p>

                    Attempt Only

                </p>

            </div>

        </div>


        <!-- RULES -->

        <div class="rules-box">

            <h3 class="rules-title">

                📌 Quiz Instructions

            </h3>

            <ul class="rules-list">

                <li>
                    Read every question carefully before answering.
                </li>

                <li>
                    Each question has only one correct answer.
                </li>

                <li>
                    You cannot reattempt the quiz after submission.
                </li>

                <li>
                    Quiz will auto submit when time is over.
                </li>

                <li>
                    Do not refresh the page during the exam.
                </li>

                <li>
                    Your final score will appear after submission.
                </li>

            </ul>

        </div>


        <!-- BUTTONS -->

        <div class="btn-group-custom">

            <!-- BACK -->

            <a href="{{ route('dashboard') }}"
               class="back-btn">

                ← Back

            </a>


            <!-- START QUIZ -->

            <a href="{{ route('tests.start', $test->id) }}"
               class="start-btn">

                🚀 Start Quiz

            </a>

        </div>

    </div>

</div>

@endsection
