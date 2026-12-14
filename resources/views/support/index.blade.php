@extends('layouts.master')
@section('content')

<div class="dashboard-grid" style="max-width: 900px;">

    <!-- TITLE -->
    <div class="title-box" style="text-align: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin-bottom: 10px;">
            📞 Support & FAQ
        </h1>
        <p style="color: var(--text-muted); font-size: 18px;">
            Need help? Find answers to your most common questions.
        </p>
    </div>

    <div class="dashboard-panel" style="padding: 0; overflow: hidden;">
        <div class="panel-header-row" style="padding: 24px; margin: 0; border-bottom: 1px solid var(--border-color); background: rgba(0,0,0,0.2);">
            <h2 class="section-header-title" style="margin: 0;">Frequently Asked Questions</h2>
        </div>
        <div style="padding: 30px;">
            
            <div style="margin-bottom: 25px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 16px; transition: 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='rgba(255,255,255,0.02)'">
                <h3 style="color: var(--color-primary); margin-top: 0; margin-bottom: 10px; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                    <span style="background: rgba(124, 58, 237, 0.2); width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">1</span>
                    How do I take a quiz?
                </h3>
                <p style="color: var(--text-muted); margin-bottom: 0; line-height: 1.6;">Navigate to the Dashboard and click on "Start Quiz" next to any available test. Once the timer starts, you cannot pause the quiz.</p>
            </div>

            <div style="margin-bottom: 25px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 16px; transition: 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='rgba(255,255,255,0.02)'">
                <h3 style="color: var(--color-primary); margin-top: 0; margin-bottom: 10px; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                    <span style="background: rgba(124, 58, 237, 0.2); width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">2</span>
                    What happens if I fail a quiz?
                </h3>
                <p style="color: var(--text-muted); margin-bottom: 0; line-height: 1.6;">If you score less than 50%, you will fail. Some quizzes allow you to retry. You cannot proceed to a "Second Round" if you fail.</p>
            </div>

            <div style="margin-bottom: 25px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 16px; transition: 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='rgba(255,255,255,0.02)'">
                <h3 style="color: var(--color-primary); margin-top: 0; margin-bottom: 10px; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                    <span style="background: rgba(124, 58, 237, 0.2); width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">3</span>
                    What is the Second Round?
                </h3>
                <p style="color: var(--text-muted); margin-bottom: 0; line-height: 1.6;">If you pass a quiz, you will see a "Take Second Round" button on your results page. This will give you 10 minutes to answer 15 shuffled questions from the same topic.</p>
            </div>

            <div style="margin-bottom: 0; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 16px; transition: 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='rgba(255,255,255,0.02)'">
                <h3 style="color: var(--color-primary); margin-top: 0; margin-bottom: 10px; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                    <span style="background: rgba(124, 58, 237, 0.2); width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">4</span>
                    How do I check my global ranking?
                </h3>
                <p style="color: var(--text-muted); margin-bottom: 0; line-height: 1.6;">Click on the "Leaderboard" tab in your dashboard to see how your average percentage and total score stack up against other students.</p>
            </div>

        </div>
    </div>

</div>

@endsection
