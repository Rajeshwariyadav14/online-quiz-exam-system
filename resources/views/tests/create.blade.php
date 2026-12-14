@extends('layouts.master')

@section('content')

<style>

body{
    background:#0f172a;
}

/* MAIN WRAPPER */

.quiz-wrapper{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:40px 15px;

    background:
    linear-gradient(rgba(0,0,0,0.78), rgba(0,0,0,0.78)),
    url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=2070&auto=format&fit=crop');

    background-size:cover;

    background-position:center;
}


/* GLASS CARD */

.glass-card{

    width:100%;

    max-width:700px;

    background:rgba(17,24,39,0.88);

    backdrop-filter:blur(12px);

    border-radius:25px;

    padding:45px;

    color:white;

    box-shadow:0 10px 40px rgba(0,0,0,0.7);
}


/* BACK BUTTON */

.back-btn{

    display:inline-block;

    margin-bottom:25px;

    color:#38bdf8;

    text-decoration:none;

    font-size:18px;

    font-weight:bold;

    transition:0.3s;
}

.back-btn:hover{

    color:white;

    transform:translateX(-5px);
}


/* TITLE */

.quiz-title{

    text-align:center;

    font-size:42px;

    font-weight:bold;

    margin-bottom:35px;

    color:white;
}


/* LABEL */

.form-label{

    color:white;

    font-size:18px;

    margin-bottom:10px;

    font-weight:600;
}


/* INPUT */

.form-control{

    background:rgba(255,255,255,0.12);

    border:1px solid rgba(255,255,255,0.2);

    color:white;

    border-radius:12px;

    padding:14px;

    font-size:17px;
}

.form-control::placeholder{

    color:#d1d5db;
}

.form-control:focus{

    background:rgba(255,255,255,0.15);

    color:white;

    border-color:#3b82f6;

    box-shadow:none;
}


/* BUTTON */

.main-btn{

    background:linear-gradient(135deg,#06b6d4,#2563eb);

    border:none;

    padding:15px;

    border-radius:50px;

    color:white;

    font-size:22px;

    font-weight:bold;

    transition:0.4s;
}

.main-btn:hover{

    transform:scale(1.02);

    box-shadow:0 0 20px #2563eb;

    color:white;
}


/* ALERT */

.alert{

    border-radius:15px;
}


/* INFO BOX */

.info-box{

    background:rgba(255,255,255,0.08);

    border-left:5px solid #06b6d4;

    padding:15px;

    border-radius:12px;

    margin-bottom:25px;

    color:#dbeafe;
}

</style>


<div class="quiz-wrapper">

    <div class="glass-card">

        <!-- BACK BUTTON -->

        <a href="{{ url('/home') }}" class="back-btn">

            ← Back To Dashboard

        </a>


        <!-- TITLE -->

        <h2 class="quiz-title">

            ➕ Create New Quiz

        </h2>


        <!-- INFO -->

        <div class="info-box">

            🎯 Create professional online quizzes with timer support.

        </div>


        <!-- ERRORS -->

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- FORM -->

        <form action="{{ route('tests.store') }}"
              method="POST">

            @csrf


            <!-- QUIZ TITLE -->

            <div class="mb-4">

                <label class="form-label">

                    📝 Quiz Title

                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Enter quiz title"
                    value="{{ old('title') }}"
                    required
                >

            </div>


            <!-- DESCRIPTION -->

            <div class="mb-4">

                <label class="form-label">

                    📄 Description

                </label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="5"
                    placeholder="Enter quiz description"
                    required
                >{{ old('description') }}</textarea>

            </div>


            <!-- QUIZ DURATION -->

            <div class="mb-4">

                <label class="form-label">

                    ⏰ Quiz Duration (Minutes)

                </label>

                <input
                    type="number"
                    name="duration"
                    class="form-control"
                    placeholder="Enter duration in minutes"
                    value="{{ old('duration', 30) }}"
                    min="1"
                    required
                >

            </div>


            <!-- PREREQUISITE QUIZ -->

            <div class="mb-4">

                <label class="form-label">

                    🔒 Prerequisite Quiz (Next Round Logic)

                </label>

                <select name="required_test_id" class="form-control" style="background-color: #111827; color: white;">
                    <option value="">None (Available Immediately)</option>
                    @if(isset($tests))
                        @foreach($tests as $t)
                            <option value="{{ $t->id }}" {{ old('required_test_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->title }}
                            </option>
                        @endforeach
                    @endif
                </select>

            </div>

            <!-- IS SECOND ROUND -->

            <div class="mb-4" style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="is_second_round" id="is_second_round" value="1" style="width: 20px; height: 20px;">
                <label for="is_second_round" class="form-label" style="margin-bottom: 0;">
                    Is Second Round? (Forces 10 minutes and 15 questions)
                </label>
            </div>

            <!-- SUBMIT BUTTON -->

            <button type="submit"
                    class="btn main-btn w-100">

                💾 Save Quiz

            </button>

        </form>

    </div>

</div>

@endsection
