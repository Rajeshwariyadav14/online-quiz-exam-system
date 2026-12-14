@extends('layouts.master')

@section('content')

<style>

body{
    background:#0f172a;
}

/* MAIN */

.exam-wrapper{

    padding:40px 15px;
}


/* CARD */

.exam-card{

    border:none;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 10px 35px rgba(0,0,0,0.4);
}


/* HEADER */

.exam-header{

    background:#111827;

    color:white;

    padding:20px 25px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;
}


/* TIMER */

.timer-box{

    background:#facc15;

    color:#111827;

    padding:12px 20px;

    border-radius:12px;

    font-size:20px;

    font-weight:bold;
}


/* QUESTION */

.question-card{

    border:1px solid #e5e7eb;

    border-radius:15px;

    padding:25px;

    margin-bottom:25px;

    background:white;

    transition:0.3s;
}

.question-card:hover{

    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}


/* CODE */

.code-box{

    background:#111827;

    color:#22c55e;

    padding:15px;

    border-radius:12px;

    overflow:auto;

    margin-top:15px;

    margin-bottom:20px;
}


/* OPTION */

.form-check{

    padding:12px 15px;

    border-radius:10px;

    transition:0.3s;

    margin-bottom:10px;
}

.form-check:hover{

    background:#f3f4f6;
}


/* BUTTON */

.submit-btn{

    background:linear-gradient(
        135deg,
        #16a34a,
        #22c55e
    );

    border:none;

    padding:14px 40px;

    border-radius:50px;

    font-size:20px;

    font-weight:bold;

    transition:0.3s;
}

.submit-btn:hover{

    transform:scale(1.03);

    box-shadow:0 0 20px rgba(34,197,94,0.4);
}


/* WARNING */

.warning-box{

    background:#fee2e2;

    color:#991b1b;

    padding:12px 20px;

    border-radius:12px;

    margin-bottom:20px;

    font-weight:bold;
}

</style>


<div class="container exam-wrapper">

    <div class="card exam-card">


        <!-- HEADER -->

        <div class="exam-header">

            <h3>

                📝 {{ $test->title ?? 'Quiz' }}

            </h3>


            <!-- TIMER -->

            <div class="timer-box">

                ⏰ Time Left:

                <span id="timer">

                    {{ $test->duration }}:00

                </span>

            </div>

        </div>


        <!-- BODY -->

        <div class="card-body">


            <!-- WARNING -->

            <div class="warning-box">

                ⚠ Do not switch tabs or exit fullscreen during exam.

            </div>


            @if($test->questions->count() > 0)

                <!-- FORM -->

                <form id="quiz-form"
                      method="POST"
                      action="{{ route('results.store') }}">

                    @csrf

                    <input type="hidden"
                           name="test_id"
                           value="{{ $test->id }}">


                    <!-- QUESTIONS -->

                    @foreach($test->questions as $key => $question)

                        <div class="question-card">

                            <!-- QUESTION -->

                            <h5 class="mb-4">

                                Q{{ $key + 1 }}.

                                {!! nl2br(
                                    e($question->question_text)
                                ) !!}

                            </h5>


                            <!-- CODE -->

                            @if($question->code_snippet)

                                <div class="code-box">

<pre>{{ $question->code_snippet }}</pre>

                                </div>

                            @endif


                            <!-- OPTIONS -->

                            @foreach($question->options as $option)

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="answers[{{ $question->id }}]"
                                        value="{{ $option->id }}"
                                        id="option{{ $option->id }}"
                                        required
                                    >

                                    <label
                                        class="form-check-label"
                                        for="option{{ $option->id }}"
                                    >

                                        {{ $option->option }}

                                    </label>

                                </div>

                            @endforeach

                        </div>

                    @endforeach


                    <!-- SUBMIT -->

                    <div class="text-center mt-5">

                        <button type="submit"
                                class="btn submit-btn">

                            🚀 Submit Quiz

                        </button>

                    </div>

                </form>

            @else

                <div class="text-center py-5">

                    <h4>

                        😔 No Questions Found

                    </h4>

                </div>

            @endif

        </div>

    </div>

</div>


<!-- ================================================= -->
<!-- TIMER SCRIPT -->
<!-- ================================================= -->

<script>

    // TIMER

    let duration = {{ $test->duration }} * 60;

    let timer = duration;

    let countdown = setInterval(function () {

        let minutes = parseInt(timer / 60);

        let seconds = parseInt(timer % 60);

        minutes = minutes < 10
            ? "0" + minutes
            : minutes;

        seconds = seconds < 10
            ? "0" + seconds
            : seconds;

        document.getElementById('timer').innerHTML =
            minutes + ":" + seconds;


        // LAST MINUTE WARNING

        if (timer <= 60) {

            document.getElementById('timer')
                    .style.color = 'red';

        }


        // AUTO SUBMIT

        if (--timer < 0) {

            clearInterval(countdown);

            alert(
                '⏰ Time is over! Quiz submitted automatically.'
            );

            document.getElementById('quiz-form')
                    .submit();

        }

    }, 1000);

</script>


<!-- ================================================= -->
<!-- ANTI CHEAT SCRIPT -->
<!-- ================================================= -->

<script>

    // =================================================
    // FULLSCREEN MODE
    // =================================================

    document.documentElement.requestFullscreen();


    // =================================================
    // DISABLE RIGHT CLICK
    // =================================================

    document.addEventListener(
        'contextmenu',
        function(e){

            e.preventDefault();

        }
    );


    // =================================================
    // DISABLE COPY
    // =================================================

    document.addEventListener(
        'copy',
        function(e){

            e.preventDefault();

        }
    );


    // =================================================
    // DISABLE PASTE
    // =================================================

    document.addEventListener(
        'paste',
        function(e){

            e.preventDefault();

        }
    );


    // =================================================
    // TAB SWITCH DETECTION
    // =================================================

    let cheatCount = 0;

    document.addEventListener(
        "visibilitychange",
        function () {

            if (document.hidden) {

                cheatCount++;

                alert(
                    "⚠ Warning!\n\n" +
                    "Tab switching detected.\n" +
                    "Attempt: " + cheatCount
                );


                // AUTO SUBMIT AFTER 3 WARNINGS

                if (cheatCount >= 3) {

                    alert(
                        "❌ Quiz auto submitted due to cheating attempts."
                    );

                    document.getElementById(
                        'quiz-form'
                    ).submit();

                }

            }

        }
    );


    // =================================================
    // EXIT FULLSCREEN DETECTION
    // =================================================

    document.addEventListener(
        "fullscreenchange",
        function() {

            if (!document.fullscreenElement) {

                alert(
                    "⚠ Fullscreen mode is required during exam."
                );

                document.documentElement
                        .requestFullscreen();

            }

        }
    );

</script>

@endsection
