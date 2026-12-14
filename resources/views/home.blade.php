@extends('layouts.master')

@section('content')


<div class="dashboard-grid">
    <!-- HERO BANNER -->
    <section class="hero-banner">
        <div class="hero-info">
            <span class="hero-tagline">Good to see you again,</span>
            <h1 class="hero-title">{{ Auth::user()->name }} 👋</h1>
            <p class="hero-desc">
                @if(Auth::user()->role_id == 1)
                    Configure quizzes, review question banks, manage registrations, and extract system activity metrics in real-time.
                @else
                    Track your learning progress, test your skills in regular quizzes, and push your rank on the leaderboard.
                @endif
            </p>
            <div class="hero-actions">
                <a href="{{ route('tests.index') }}" class="btn-hero-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                        <path d="M2 17l10 5 10-5M2 12l10 5 10-5"></path>
                    </svg>
                    @if(Auth::user()->role_id == 1) Manage Quizzes @else Start New Quiz @endif
                </a>
                <a href="{{ route('results.index') }}" class="btn-hero-secondary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                    View My Results
                </a>
            </div>
        </div>

        <div class="hero-visuals">
            <!-- Radial Progress Gauge Widget -->
            <div class="progress-widget" style="position: relative;">
                <svg class="radial-progress-svg" viewBox="0 0 120 120">
                    <defs>
                        <linearGradient id="progressGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#8b5cf6" />
                            <stop offset="100%" stop-color="#3b82f6" />
                        </linearGradient>
                    </defs>
                    <circle class="radial-bg" cx="60" cy="60" r="55"></circle>
                    <circle class="radial-fill" cx="60" cy="60" r="55"></circle>
                </svg>
                <div class="progress-text-container">
                    <span class="progress-percentage">{{ number_format($averageScore, 0) }}%</span>
                    <span class="progress-label">Progress</span>
                </div>
            </div>

            <!-- Trophy Showcase Illustration -->
            <div class="trophy-showcase">
                <div class="trophy-glow"></div>
                <!-- Premium SVG Trophy Graphic -->
                <svg width="110" height="110" viewBox="0 0 64 64" fill="none">
                    <defs>
                        <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#fef08a" />
                            <stop offset="50%" stop-color="#eab308" />
                            <stop offset="100%" stop-color="#ca8a04" />
                        </linearGradient>
                        <linearGradient id="trophyBase" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#a855f7" />
                            <stop offset="100%" stop-color="#6366f1" />
                        </linearGradient>
                    </defs>
                    <!-- Pedestal -->
                    <rect x="18" y="52" width="28" height="6" rx="2" fill="#312e81" />
                    <rect x="22" y="46" width="20" height="6" rx="1" fill="url(#trophyBase)" />
                    <!-- Pillar stem -->
                    <path d="M30 36h4v10h-4z" fill="url(#goldGrad)" />
                    <!-- Main cup body -->
                    <path d="M16 12h32v12c0 8.84-7.16 16-16 16s-16-7.16-16-16V12z" fill="url(#goldGrad)" />
                    <!-- Handles left & right -->
                    <path d="M16 16H8v8c0 4.42 3.58 8 8 8v-2c-3.31 0-6-2.69-6-6v-6h6v-2z" fill="url(#goldGrad)" opacity="0.9" />
                    <path d="M48 16h8v8c0 4.42-3.58 8-8 8v-2c3.31 0 6-2.69 6-6v-6h-6v-2z" fill="url(#goldGrad)" opacity="0.9" />
                    <!-- Decorative star icon in cup -->
                    <path d="M32 20l2.5 5.5H40l-4.5 3.5 2 6-5.5-4.5-5.5 4.5 2-6L24 25.5h5.5l2.5-5.5z" fill="#fef08a" />
                </svg>
            </div>
        </div>
    </section>

    <!-- 4 STATS SUMMARY CARDS -->
    <section class="stats-summary-grid">
        <!-- Quizzes Taken Card -->
        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                </div>
                <span class="summary-trend positive">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
                    @if(Auth::user()->role_id == 1) Active @else ↑ 6 this month @endif
                </span>
            </div>
            <span class="summary-value">{{ $quizzesTaken }}</span>
            <span class="summary-label">@if(Auth::user()->role_id == 1) Quizzes Taken System @else Quizzes Taken @endif</span>
            
            <!-- Sparkline Chart SVG -->
            <svg class="summary-sparkline" viewBox="0 0 100 30">
                <path d="M0,25 Q15,10 30,20 T60,5 T90,22 T100,10" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round"></path>
            </svg>
        </div>

        <!-- Average Score Card -->
        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box green">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
                <span class="summary-trend positive">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
                    ↑ 8% this month
                </span>
            </div>
            <span class="summary-value">{{ number_format($averageScore, 0) }}%</span>
            <span class="summary-label">Average Score</span>
            
            <!-- Sparkline Chart SVG -->
            <svg class="summary-sparkline" viewBox="0 0 100 30">
                <path d="M0,20 Q20,28 40,15 T70,5 T100,12" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round"></path>
            </svg>
        </div>

        <!-- Rank Card -->
        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box orange">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                    </svg>
                </div>
                <span class="summary-trend neutral">Top 10%</span>
            </div>
            <span class="summary-value">@if($myRank != '-') #{{ $myRank }} @else - @endif</span>
            <span class="summary-label">@if(Auth::user()->role_id == 1) Top Rank User @else Your Current Rank @endif</span>
            
            <!-- Sparkline Chart SVG -->
            <svg class="summary-sparkline" viewBox="0 0 100 30">
                <path d="M0,5 Q30,12 50,22 T80,8 T100,2" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"></path>
            </svg>
        </div>

        <!-- Badges Card -->
        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon-box purple">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon>
                        <line x1="12" y1="22" x2="12" y2="2.01"></line>
                        <path d="M2 8.5l10 6.5 10-6.5"></path>
                    </svg>
                </div>
                <span class="summary-trend highlight">Great job!</span>
            </div>
            <span class="summary-value">{{ $badgesCount }}</span>
            <span class="summary-label">@if(Auth::user()->role_id == 1) Active Quizzes @else Badges Earned @endif</span>
            
            <!-- Sparkline Chart SVG -->
            <svg class="summary-sparkline" viewBox="0 0 100 30">
                <path d="M0,28 Q15,5 45,18 T75,10 T100,20" fill="none" stroke="#a855f7" stroke-width="2" stroke-linecap="round"></path>
            </svg>
        </div>
    </section>

    <!-- QUICK ACTIONS -->
    <section class="quick-actions-section">
        <h2 class="section-header-title">Quick Actions</h2>
        <div class="quick-actions-row">
            <!-- Action 1: My Quizzes -->
            <a href="{{ route('tests.index') }}" class="action-tile">
                <div class="action-tile-left">
                    <div class="action-icon-wrapper blue">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                    </div>
                    <div class="action-details">
                        <span class="action-name">My Quizzes</span>
                        <span class="action-sub">View all quizzes</span>
                    </div>
                </div>
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>

            <!-- Action 2: My Results -->
            <a href="{{ route('results.index') }}" class="action-tile">
                <div class="action-tile-left">
                    <div class="action-icon-wrapper green">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                    </div>
                    <div class="action-details">
                        <span class="action-name">My Results</span>
                        <span class="action-sub">Check performance</span>
                    </div>
                </div>
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>

            <!-- Action 3: My Profile -->
            <a href="{{ route('profile.edit') }}" class="action-tile">
                <div class="action-tile-left">
                    <div class="action-icon-wrapper purple">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="action-details">
                        <span class="action-name">My Profile</span>
                        <span class="action-sub">Edit profile</span>
                    </div>
                </div>
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>

            <!-- Action 4: Leaderboard -->
            <a href="{{ route('leaderboard.index') }}" class="action-tile">
                <div class="action-tile-left">
                    <div class="action-icon-wrapper orange">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                            <path d="M4 22h16"></path>
                            <path d="M10 14.66V17c0 .55-.45 1-1 1H4v2h16v-2h-5c-.55 0-1-.45-1-1v-2.34"></path>
                            <path d="M12 2a5 5 0 0 0-5 5v3c0 .55.45 1 1 1h8c.55 0 1-.45 1-1V7a5 5 0 0 0-5-5z"></path>
                        </svg>
                    </div>
                    <div class="action-details">
                        <span class="action-name">Leaderboard</span>
                        <span class="action-sub">See rankings</span>
                    </div>
                </div>
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>

            <!-- Action 5: Support -->
            <a href="{{ route('support.index') }}" class="action-tile">
                <div class="action-tile-left">
                    <div class="action-icon-wrapper pink">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <div class="action-details">
                        <span class="action-name">Support</span>
                        <span class="action-sub">Get help</span>
                    </div>
                </div>
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
        </div>
    </section>

    <!-- DUAL PANELS: RECENT QUIZZES vs TOP STUDENTS -->
    <div class="dual-panels-row">
        <!-- Recent Quizzes Panel -->
        <section class="dashboard-panel">
            <div class="panel-header-row">
                <h2 class="section-header-title">Recent Quizzes</h2>
                <a href="{{ route('results.index') }}" class="panel-link-btn">View All</a>
            </div>

            <div class="recent-quizzes-list">
                @forelse($recentQuizzes as $attempt)
                    @php
                        $scorePct = $attempt->percentage;
                        $isPassed = $attempt->status == 'PASS' || $scorePct >= 50;
                        $title = $attempt->test->title ?? 'Quiz Attempt';
                        
                        // Select nice code initial
                        $badgeClass = 'general';
                        $code = 'QS';
                        if (stripos($title, 'javascript') !== false) { $badgeClass = 'js'; $code = 'JS'; }
                        elseif (stripos($title, 'python') !== false) { $badgeClass = 'py'; $code = 'PY'; }
                        elseif (stripos($title, 'database') !== false || stripos($title, 'sql') !== false) { $badgeClass = 'db'; $code = 'DB'; }
                    @endphp
                    <a href="{{ route('results.show', $attempt->id) }}" class="quiz-row-item">
                        <div class="quiz-row-left">
                            <div class="quiz-code-badge {{ $badgeClass }}">{{ $code }}</div>
                            <div class="quiz-row-details">
                                <span class="quiz-row-title">{{ $title }}</span>
                                <span class="quiz-row-date">Completed on {{ $attempt->created_at ? $attempt->created_at->format('M d, Y') : 'May 20, 2025' }}</span>
                            </div>
                        </div>
                        <div class="quiz-row-right">
                            <span class="score-badge {{ $isPassed ? 'pass' : 'fail' }}">{{ number_format($scorePct, 0) }}%</span>
                            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </div>
                    </a>
                @empty
                    <div style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                        No quiz attempts recorded yet.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Top Students Panel -->
        <section class="dashboard-panel">
            <div class="panel-header-row">
                <h2 class="section-header-title">Top Students</h2>
                <a href="{{ route('leaderboard.index') }}" class="panel-link-btn">View Leaderboard</a>
            </div>

            <div class="top-students-list">
                @forelse($topStudents as $rankIdx => $entry)
                    @php
                        $entryName = $entry->user->name ?? 'Student';
                        $isMe = $entry->user_id == Auth::id();
                        $rankClass = 'other';
                        if ($rankIdx == 0) $rankClass = 'gold';
                        elseif ($rankIdx == 1) $rankClass = 'silver';
                        elseif ($rankIdx == 2) $rankClass = 'bronze';
                        
                        $initials = '';
                        if($entryName) {
                            $parts = explode(' ', $entryName);
                            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                        }
                    @endphp
                    <div class="student-row">
                        <div class="student-row-left">
                            <span class="rank-indicator {{ $rankClass }}">{{ $rankIdx + 1 }}</span>
                            <div class="student-avatar {{ $isMe ? 'you' : '' }}">{{ $initials ?: 'ST' }}</div>
                            <span class="student-name {{ $isMe ? 'you' : '' }}">{{ $entryName }} @if($isMe) (You) @endif</span>
                        </div>
                        <span class="student-score {{ $isMe ? 'you' : '' }}">{{ number_format($entry->avg_pct, 0) }}%</span>
                    </div>
                @empty
                    <div style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                        No rankings calculated yet.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- COPYRIGHT FOOTER -->
    <footer class="dashboard-footer">
        © {{ date('Y') }} Quiz System. All rights reserved.
    </footer>
</div>
@endsection
