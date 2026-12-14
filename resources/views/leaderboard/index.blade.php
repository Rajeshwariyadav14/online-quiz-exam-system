@extends('layouts.master')

@section('content')

<div class="dashboard-grid">

    <!-- TITLE -->
    <div class="title-box" style="text-align: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin-bottom: 10px;">
            🏆 Global Leaderboard
        </h1>
        <p style="color: var(--text-muted); font-size: 18px;">
            Top students ranked by average performance.
        </p>
    </div>

    <div class="dashboard-panel" style="padding: 0; overflow: hidden;">
        
        <div class="panel-header-row" style="padding: 24px; margin: 0; border-bottom: 1px solid var(--border-color); background: rgba(0,0,0,0.2);">
            <h2 class="section-header-title" style="margin: 0;">Top Students</h2>
        </div>

        <div style="overflow-x: auto; padding: 24px;">
            <div class="top-students-list">
                <!-- Header row for context -->
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 0 16px 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.05); margin-bottom: 12px;">
                    <div style="display: flex; gap: 40px; color: var(--text-muted); font-size: 13px; font-weight: 600; text-transform: uppercase;">
                        <span style="width: 40px; text-align: center;">Rank</span>
                        <span>Student</span>
                    </div>
                    <div style="display: flex; gap: 40px; color: var(--text-muted); font-size: 13px; font-weight: 600; text-transform: uppercase; text-align: right;">
                        <span style="width: 80px;">Tests</span>
                        <span style="width: 80px;">Score</span>
                        <span style="width: 80px;">Avg %</span>
                    </div>
                </div>

                @forelse($leaderboard as $key => $entry)
                    @php
                        $isMe = Auth::id() == $entry->user_id;
                        $rankClass = 'other';
                        if ($key == 0) $rankClass = 'gold';
                        elseif ($key == 1) $rankClass = 'silver';
                        elseif ($key == 2) $rankClass = 'bronze';

                        $initials = 'US';
                        if(isset($entry->user->name)){
                            $parts = explode(' ', $entry->user->name);
                            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                        }
                    @endphp
                    <div class="student-row" style="{{ $isMe ? 'background: rgba(168, 85, 247, 0.08); border-color: rgba(168, 85, 247, 0.3);' : '' }}">
                        <div class="student-row-left">
                            <span class="rank-indicator {{ $rankClass }}">{{ $key + 1 }}</span>
                            <div class="student-avatar {{ $isMe ? 'you' : '' }}">{{ $initials }}</div>
                            <span class="student-name {{ $isMe ? 'you' : '' }}">{{ $entry->user->name ?? 'Unknown' }} @if($isMe) (You) @endif</span>
                        </div>
                        
                        <div style="display: flex; gap: 40px; text-align: right; align-items: center;">
                            <span style="width: 80px; color: white;">{{ $entry->total_tests }}</span>
                            <span style="width: 80px; color: white;">{{ $entry->total_score }}</span>
                            <span class="student-score {{ $isMe ? 'you' : '' }}" style="width: 80px; color: var(--color-primary);">{{ number_format($entry->avg_percentage, 1) }}%</span>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        No tests taken yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection
