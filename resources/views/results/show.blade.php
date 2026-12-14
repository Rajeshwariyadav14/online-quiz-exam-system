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
    background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 100vh;
}

/* =========================
   RESULT CONTAINER
========================= */
.result-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 150px);
    padding: 40px 20px;
}

.result-card {
    background: rgba(7, 16, 45, 0.88);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 28px;
    padding: 50px 60px;
    width: 100%;
    max-width: 600px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
}

.result-icon {
    font-size: 80px;
    margin-bottom: 20px;
}

.result-title {
    color: white;
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 10px;
}

.result-subtitle {
    color: #9ca3af;
    font-size: 18px;
    margin-bottom: 40px;
}

/* =========================
   STATS GRID
========================= */
.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 40px;
}

.stat-box {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    padding: 25px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.stat-box h3 {
    color: #06b6d4;
    font-size: 40px;
    font-weight: bold;
    margin: 0 0 10px 0;
}

.stat-box p {
    color: #d1d5db;
    margin: 0;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* =========================
   BADGE
========================= */
.status-badge {
    display: inline-block;
    padding: 12px 30px;
    border-radius: 50px;
    font-size: 20px;
    font-weight: bold;
    color: white;
    margin-bottom: 40px;
    letter-spacing: 1px;
}

.status-badge.pass {
    background: linear-gradient(135deg, #10b981, #059669);
    box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
}

.status-badge.fail {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 5px 20px rgba(239, 68, 68, 0.4);
}

/* =========================
   ACTION BUTTONS
========================= */
.action-btns {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.btn-custom {
    padding: 14px 28px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
    border: none;
}

.btn-primary-custom {
    background: linear-gradient(90deg, #06b6d4, #2563eb);
    color: white;
}

.btn-primary-custom:hover {
    box-shadow: 0 0 20px rgba(37, 99, 235, 0.5);
    color: white;
}

.btn-secondary-custom {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.btn-secondary-custom:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}
</style>

<div class="result-wrapper">
    <div class="result-card">
        
        @if($result->percentage >= 50)
            <div class="result-icon">🎉</div>
            <h1 class="result-title">Congratulations!</h1>
        @else
            <div class="result-icon">😔</div>
            <h1 class="result-title">Needs Improvement</h1>
        @endif

        <p class="result-subtitle">{{ $result->test->title ?? 'Quiz' }} - {{ $result->user->name ?? 'Student' }}</p>

        <div class="status-badge {{ $result->percentage >= 50 ? 'pass' : 'fail' }}">
            {{ $result->percentage >= 50 ? 'PASSED' : 'FAILED' }}
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <h3>{{ $result->score }} / {{ $result->total_questions }}</h3>
                <p>Correct</p>
            </div>
            <div class="stat-box">
                <h3 style="color: #3b82f6;">{{ $result->percentage }}%</h3>
                <p>Score</p>
            </div>
        </div>

        <div class="action-btns">
            @if($result->percentage >= 50)
                <a href="{{ route('tests.start', ['test' => $result->test_id, 'round' => 2]) }}" class="btn-custom btn-primary-custom" style="background: linear-gradient(90deg, #10b981, #059669);">🚀 Take Second Round</a>
            @endif
            <a href="{{ route('tests.index') }}" class="btn-custom btn-primary-custom">Try Another Quiz</a>
            <a href="{{ route('results.index') }}" class="btn-custom btn-secondary-custom">Back to Dashboard</a>
        </div>

    </div>
</div>

@endsection
