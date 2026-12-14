@extends('layouts.master')

@section('content')

<div class="dashboard-grid">

    <!-- TITLE -->
    <div class="title-box" style="text-align: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin-bottom: 10px;">
            📊 Quiz Results Dashboard
        </h1>
        <p style="color: var(--text-muted); font-size: 18px;">
            Track student performance, quiz analytics and exam progress.
        </p>
    </div>

    <!-- STATS -->
    <div class="stats-summary-grid">

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box blue">
                    📚
                </div>
            </div>
            <span class="summary-value">{{ count($results) }}</span>
            <span class="summary-label">Total Results</span>
        </div>

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box green">
                    ✅
                </div>
            </div>
            <span class="summary-value">{{ $results->where('result', '>=', 50)->count() }}</span>
            <span class="summary-label">Passed</span>
        </div>

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box pink">
                    ❌
                </div>
            </div>
            <span class="summary-value">{{ $results->where('result', '<', 50)->count() }}</span>
            <span class="summary-label">Failed</span>
        </div>

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box orange">
                    🏆
                </div>
            </div>
            <span class="summary-value">{{ number_format($results->avg('percentage') ?? 0, 0) }}%</span>
            <span class="summary-label">Average Score</span>
        </div>

    </div>

    <!-- TABLE PANEL -->
    <div class="dashboard-panel" style="padding: 0; overflow: hidden;">

        <div class="panel-header-row" style="padding: 24px; margin: 0; border-bottom: 1px solid var(--border-color); background: rgba(0,0,0,0.2);">
            <h2 class="section-header-title" style="margin: 0;">Detailed Results</h2>
        </div>

        @if(count($results) > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background: rgba(255,255,255,0.02); border-bottom: 1px solid var(--border-color);">
                    <tr>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">ID</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">User</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Quiz</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Score</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Status</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $result)
                    <tr class="quiz-row-item" style="border-radius: 0; border-bottom: 1px solid rgba(255,255,255,0.03);">
                        <td style="padding: 16px 24px; color: var(--text-muted);">#{{ $result->id }}</td>
                        <td style="padding: 16px 24px; font-weight: 600;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div class="student-avatar" style="width: 32px; height: 32px; font-size: 11px;">
                                    @php
                                        $initials = 'US';
                                        if(isset($result->user->name)){
                                            $parts = explode(' ', $result->user->name);
                                            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                                        }
                                    @endphp
                                    {{ $initials }}
                                </div>
                                {{ $result->user->name ?? 'N/A' }}
                            </div>
                        </td>
                        <td style="padding: 16px 24px; color: white;">{{ $result->test->title ?? 'Quiz' }}</td>
                        <td style="padding: 16px 24px; font-weight: 700; color: var(--color-primary);">{{ $result->percentage ?? 0 }}%</td>
                        <td style="padding: 16px 24px;">
                            @if(($result->percentage ?? 0) >= 50)
                                <span class="score-badge pass">Passed</span>
                            @else
                                <span class="score-badge fail">Failed</span>
                            @endif
                        </td>
                        <td style="padding: 16px 24px;">
                            <a href="{{ route('results.show', $result->id) }}" class="panel-link-btn" style="padding: 6px 12px;">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <!-- NO RESULT -->
        <div style="padding: 80px 20px; text-align: center;">
            <h2 style="font-size: 30px; margin-bottom: 15px; color: white;">😔 No Results Found</h2>
            <p style="color: var(--text-muted); font-size: 16px;">Start attempting quizzes to see results here.</p>
        </div>
        @endif

    </div>

</div>

@endsection
