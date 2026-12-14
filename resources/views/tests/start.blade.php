@extends('layouts.master')

@section('content')

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    background:
    linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

/* MAIN WRAPPER */

.quiz-wrapper{

    min-height:100vh;

    padding:40px 15px;

    display:flex;

    justify-content:center;

    align-items:center;
}


/* QUIZ CARD */

.quiz-card{

    width:100%;

    max-width:950px;

    background:rgba(15,23,42,0.90);

    backdrop-filter:blur(8px);

    border-radius:25px;

    overflow:hidden;

    box-shadow:0 10px 35px rgba(0,0,0,0.6);
}


/* HEADER */

.quiz-header{

    background:#111827;

    color:white;

    padding:25px 30px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;

    gap:15px;
}

.quiz-title{

    font-size:32px;

    font-weight:bold;
}


/* TIMER */

.timer-box{

    background:#facc15;

    color:#111827;

    padding:12px 20px;

    border-radius:15px;

    font-size:20px;

    font-weight:bold;
}


/* BODY */

.quiz-body{

    padding:35px;
}


/* QUESTION BOX */

.question-box{

    background:rgba(255,255,255,0.06);

    border-radius:18px;

    padding:25px;

    margin-bottom:30px;

    border:1px solid rgba(255,255,255,0.08);
}


/* QUESTION */

.question-title{

    color:white;

    font-size:24px;

    margin-bottom:25px;

    line-height:1.6;
}


/* CODE BOX */

.code-box{

    background:#000;

    color:#22c55e;

    padding:18px;

    border-radius:12px;

    margin-bottom:20px;

    overflow:auto;
}

.code-box pre{

    margin:0;

    color:#22c55e;
}


/* OPTIONS */

.option-box{

    background:rgba(255,255,255,0.08);

    border-radius:12px;

    padding:16px 18px;

    margin-bottom:15px;

    transition:0.3s;

    color:white;

    cursor:pointer;

    display:block;

    border:2px solid transparent;
}

.option-box:hover{

    background:rgba(37,99,235,0.25);
}


/* RADIO */

.form-check{

    display:flex;

    align-items:center;

    gap:14px;
}

.form-check-input{

    appearance:radio !important;

    -webkit-appearance:radio !important;

    width:22px;

    height:22px;

    cursor:pointer;

    accent-color:#2563eb;

    flex-shrink:0;
}


/* SELECTED OPTION */

.form-check-input:checked{

    transform:scale(1.1);
}

.form-check-input:checked + .option-text{

    color:#60a5fa;

    font-weight:bold;
}


/* OPTION TEXT */

.option-text{

    font-size:18px;

    transition:0.3s;
}


/* EXPLANATION */

.explanation-box{

    background:rgba(250,204,21,0.12);

    border-left:5px solid #facc15;

    color:#facc15;

    padding:15px;

    border-radius:10px;

    margin-top:20px;

    font-size:16px;
}


/* BUTTON */

.submit-btn{

    width:100%;

    border:none;

    background:linear-gradient(135deg,#06b6d4,#2563eb);

    color:white;

    padding:18px;

    border-radius:50px;

    font-size:22px;

    font-weight:bold;

    transition:0.4s;
}

.submit-btn:hover{

    transform:scale(1.02);

    box-shadow:0 0 25px #2563eb;
}


/* EMPTY */

.empty-box{

    text-align:center;

    color:white;

    padding:60px;
}


/* MOBILE */

@media(max-width:768px){

    .quiz-header{

        flex-direction:column;

        align-items:flex-start;
    }

    .quiz-title{

        font-size:25px;
    }

    .quiz-body{

        padding:20px;
    }

    .question-title{

        font-size:20px;
    }
}

</style>


<div class="quiz-wrapper">

    <div class="quiz-card">

        <!-- HEADER -->

        <div class="quiz-header">

            <div class="quiz-title">

                📝 {{ $test->title }}

            </div>

            <div class="timer-box">

                ⏰ Time Left:
                <span id="timer">

                    {{ sprintf('%02d', request('round') == 2 ? 10 : ($test->duration ?? 30)) }}:00

                </span>

            </div>

        </div>


        <!-- BODY -->

        <div class="quiz-body">

            @if($test->questions && $test->questions->count() > 0)

                <form id="quiz-form"
                      method="POST"
                      action="{{ route('tests.submit', $test->id) }}">

                    @csrf

                    @if(request('round') == 2)
                        <input type="hidden" name="is_round_2" value="1">
                    @endif

                    @foreach($test->questions as $key => $question)

                        <div class="question-box">

                            <!-- QUESTION -->

                            <h3 class="question-title">

                                Q{{ $key + 1 }}.
                                {{ $question->question }}

                            </h3>


                            <!-- CODE -->

                            @if(!empty($question->code_snippet))

                                <div class="code-box">

                                    <pre>{{ $question->code_snippet }}</pre>

                                </div>

                            @endif


                            <!-- OPTIONS -->

                            @if($question->options && $question->options->count() > 0)

                                @foreach($question->options as $option)

                                    <label class="option-box">

                                        <div class="form-check">

                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="{{ $option->id }}"
                                                required
                                            >

                                            <span class="option-text">

                                                {{ $option->option }}

                                            </span>

                                        </div>

                                    </label>

                                @endforeach

                            @else

                                <div style="color:#f87171;">

                                    No options found for this question.

                                </div>

                            @endif

                        </div>

                    @endforeach


                    <!-- SUBMIT -->

                    <button type="submit"
                            class="submit-btn">

                        🚀 Submit Quiz

                    </button>

                </form>

            @else

                <div class="empty-box">

                    <h2>

                        No Questions Found 😔

                    </h2>

                </div>

            @endif

        </div>

    </div>

</div>


<!-- TIMER SCRIPT -->

<script>

    let duration = {{ request('round') == 2 ? 10 : ($test->duration ?? 30) }} * 60;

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

        // LAST 1 MINUTE RED

        if(timer <= 60){

            document.getElementById('timer')
                    .style.color = 'red';
        }

        // AUTO SUBMIT

        if(timer <= 0){

            clearInterval(countdown);

            alert('⏰ Time is over! Quiz submitted automatically.');

            document.getElementById('quiz-form').submit();
        }

        timer--;

    }, 1000);

</script>

@endsection
