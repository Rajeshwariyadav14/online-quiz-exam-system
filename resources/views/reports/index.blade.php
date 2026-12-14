@extends('layouts.master')
@section('content')

<div class="dashboard-grid">

    <!-- TITLE -->
    <div class="title-box" style="text-align: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin-bottom: 10px;">
            📊 System Reports
        </h1>
        <p style="color: var(--text-muted); font-size: 18px;">
            Overview of platform activity and metrics.
        </p>
    </div>

    <!-- STATS -->
    <div class="stats-summary-grid">

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box blue">👥</div>
            </div>
            <span class="summary-value">{{ $totalUsers ?? 0 }}</span>
            <span class="summary-label">Total Users</span>
        </div>

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box purple">📝</div>
            </div>
            <span class="summary-value">{{ $totalTests ?? 0 }}</span>
            <span class="summary-label">Quizzes Created</span>
        </div>

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box green">🎯</div>
            </div>
            <span class="summary-value">{{ $totalResults ?? 0 }}</span>
            <span class="summary-label">Tests Taken</span>
        </div>

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box orange">📈</div>
            </div>
            <span class="summary-value">{{ $passPercentage ?? 0 }}%</span>
            <span class="summary-label">Overall Pass Rate</span>
        </div>

    </div>

    <div class="dashboard-panel" style="padding: 0; overflow: hidden;">
        
        <div class="panel-header-row" style="padding: 24px; margin: 0; border-bottom: 1px solid var(--border-color); background: rgba(0,0,0,0.2);">
            <h2 class="section-header-title" style="margin: 0;">Recent Test Results</h2>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background: rgba(255,255,255,0.02); border-bottom: 1px solid var(--border-color);">
                    <tr>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Date</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Student</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Quiz</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Score</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentResults as $result)
                    <tr class="quiz-row-item" style="border-radius: 0; border-bottom: 1px solid rgba(255,255,255,0.03);">
                        <td style="padding: 16px 24px; color: var(--text-muted);">{{ $result->created_at->format('M d, Y h:i A') }}</td>
                        <td style="padding: 16px 24px; font-weight: 600; color: white;">{{ $result->user->name ?? 'Unknown' }}</td>
                        <td style="padding: 16px 24px; color: var(--text-muted);">{{ $result->test->title ?? 'Deleted Quiz' }}</td>
                        <td style="padding: 16px 24px; font-weight: 700; color: var(--color-primary);">{{ $result->percentage }}%</td>
                        <td style="padding: 16px 24px;">
                            @if($result->status == 'PASS')
                                <span class="score-badge pass">PASS</span>
                            @else
                                <span class="score-badge fail">FAIL</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">No recent results found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
