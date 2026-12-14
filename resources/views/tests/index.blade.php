@extends('layouts.master')

@section('content')

<div class="dashboard-grid">

    <div class="dashboard-panel">

        <div class="title-box" style="text-align: center; margin-bottom: 40px;">

            <h1 class="page-title" style="margin-bottom: 10px;">
                📚 Available Quizzes
            </h1>

            <p style="color: var(--text-muted); font-size: 18px;">
                Attempt online exams and improve your performance.
            </p>

        </div>

        @if(count($tests) > 0)

        <div class="quick-actions-row" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">

            @foreach($tests as $test)

            <div class="action-tile" style="flex-direction: column; align-items: flex-start; padding: 30px;">
                
                <!-- Header -->
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; width: 100%;">
                    @php
                        // Select nice code initial
                        $badgeClass = 'general';
                        $code = 'QS';
                        if (stripos($test->title, 'javascript') !== false) { $badgeClass = 'js'; $code = 'JS'; }
                        elseif (stripos($test->title, 'python') !== false) { $badgeClass = 'py'; $code = 'PY'; }
                        elseif (stripos($test->title, 'database') !== false || stripos($test->title, 'sql') !== false) { $badgeClass = 'db'; $code = 'DB'; }
                    @endphp
                    <div class="quiz-code-badge {{ $badgeClass }}">{{ $code }}</div>
                    <h3 style="color: white; font-size: 22px; font-weight: 700; margin: 0;">
                        {{ $test->title }}
                    </h3>
                </div>

                <!-- Description -->
                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6; margin-bottom: 25px; flex-grow: 1;">
                    {{ $test->description ?? 'Start your online exam and improve your knowledge.' }}
                </p>

                <!-- Info Row -->
                <div style="display: flex; justify-content: space-between; width: 100%; margin-bottom: 25px; color: var(--color-accent); font-size: 13px; font-weight: 600; padding: 12px; background: rgba(0,0,0,0.2); border-radius: 12px;">
                    <span style="display: flex; align-items: center; gap: 6px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        30 Min
                    </span>

                    <span style="display: flex; align-items: center; gap: 6px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        {{ $test->questions->count() ?? 0 }} Questions
                    </span>
                </div>

                <!-- Action Button -->
                <a href="{{ route('tests.instructions', $test->id) }}" class="btn-hero-primary" style="width: 100%; justify-content: center;">
                    Start Quiz 
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>

            </div>

            @endforeach

        </div>

        @else

        <div class="dashboard-panel" style="text-align: center; padding: 80px 20px; background: rgba(255,255,255,0.02);">

            <h2 style="font-size: 40px; margin-bottom: 15px; color: white;">
                😔 No Quizzes Found
            </h2>

            <p style="color: var(--text-muted); font-size: 18px;">
                Create quizzes from admin panel.
            </p>

        </div>

        @endif

    </div>

</div>

@endsection
