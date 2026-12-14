@extends('layouts.master')

@section('content')

<style>
/* =========================
   BODY BACKGROUND
========================= */
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100vh;
}

/* =========================
   MAIN WRAPPER
========================= */
.view-wrapper {
    width: 100%;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 60px 20px;
}

/* =========================
   VIEW CONTAINER
========================= */
.view-container {
    width: 100%;
    max-width: 900px;
    background: rgba(7, 16, 45, 0.88);
    border-radius: 28px;
    padding: 50px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.45);
}

/* =========================
   HEADER
========================= */
.view-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding-bottom: 20px;
}

.view-header h2 {
    color: white;
    font-size: 32px;
    font-weight: 600;
    margin: 0;
}

.view-header .badge {
    background: linear-gradient(90deg, #06b6d4, #2563eb);
    padding: 8px 16px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    color: white;
}

/* =========================
   QUESTION CONTENT
========================= */
.question-box {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 30px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.question-box h4 {
    color: #06b6d4;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.question-box p {
    color: white;
    font-size: 22px;
    line-height: 1.5;
    margin: 0;
}

/* =========================
   OPTIONS LIST
========================= */
.options-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 30px;
}

.option-item {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    padding: 15px 20px;
    color: #d1d5db;
    font-size: 16px;
    display: flex;
    align-items: center;
    border: 1px solid rgba(255, 255, 255, 0.08);
    transition: 0.3s;
}

.option-item.correct {
    background: rgba(16, 185, 129, 0.15); /* Greenish tint */
    border-color: #10b981;
    color: white;
    font-weight: 600;
}

.option-item i {
    margin-right: 15px;
    font-size: 20px;
}

.option-item.correct i {
    color: #10b981;
}

/* =========================
   EXPLANATION
========================= */
.explanation-box {
    background: rgba(245, 158, 11, 0.1);
    border-left: 4px solid #f59e0b;
    padding: 20px;
    border-radius: 0 12px 12px 0;
    margin-bottom: 30px;
}

.explanation-box h4 {
    color: #f59e0b;
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 16px;
}

.explanation-box p {
    color: #d1d5db;
    margin: 0;
    line-height: 1.6;
}

/* =========================
   BACK BUTTON
========================= */
.back-btn {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
    border: 1px solid rgba(255,255,255,0.1);
}

.back-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

@media(max-width: 768px) {
    .view-container {
        padding: 30px;
    }
    .view-header h2 {
        font-size: 24px;
    }
}
</style>

<div class="view-wrapper">
    <div class="view-container">
        
        <div class="view-header">
            <h2>Question Details</h2>
            <span class="badge">{{ $question->test->title ?? 'No Topic' }}</span>
        </div>

        <div class="question-box">
            <h4>Question</h4>
            <p>{{ $question->question }}</p>
        </div>

        <div class="options-list">
            @if($question->options && count($question->options) > 0)
                @foreach($question->options as $index => $option)
                    <div class="option-item {{ $option->correct == 1 ? 'correct' : '' }}">
                        @if($option->correct == 1)
                            <i>✅</i>
                        @else
                            <i>❌</i>
                        @endif
                        {{ $option->option }}
                    </div>
                @endforeach
            @else
                <div class="option-item">
                    <i>⚠️</i> No options found for this question.
                </div>
            @endif
        </div>

        @if(!empty($question->explanation))
        <div class="explanation-box">
            <h4>💡 Explanation</h4>
            <p>{{ $question->explanation }}</p>
        </div>
        @endif

        <a href="{{ route('questions.index') }}" class="back-btn">
            ⬅ Back to Questions
        </a>

    </div>
</div>

@endsection
