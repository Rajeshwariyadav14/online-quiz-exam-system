@extends('layouts.master')

@section('content')

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    overflow-x:hidden;
    background:#000;
}

/* MAIN */

.dashboard-wrapper{

    min-height:100vh;

    width:100%;

    padding:40px 20px;

    position:relative;

    overflow:hidden;
}

/* FULL BACKGROUND IMAGE */

.dashboard-wrapper::before{

    content:"";

    position:fixed;

    inset:0;

    background:
    linear-gradient(
        rgba(0,0,0,0.45),
        rgba(0,0,0,0.45)
    ),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop');

    background-size:cover;

    background-position:center;

    background-repeat:no-repeat;

    z-index:-1;
}

/* CONTAINER */

.dashboard-container{

    width:100%;

    max-width:1300px;

    margin:auto;
}

/* TITLE */

.section-title{

    color:white;

    font-size:42px;

    font-weight:800;

    margin-bottom:35px;

    text-align:center;

    text-shadow:0 5px 20px rgba(0,0,0,0.4);
}

/* GRID */

.feature-grid{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:24px;
}

/* CARD */

.feature-card{

    border-radius:26px;

    padding:32px;

    color:white;

    transition:0.3s;

    box-shadow:0 10px 30px rgba(0,0,0,0.30);

    min-height:280px;

    display:flex;

    flex-direction:column;

    justify-content:space-between;
}

.feature-card:hover{

    transform:translateY(-8px);
}

/* ICON */

.feature-icon{

    font-size:42px;

    margin-bottom:18px;
}

/* TITLE */

.feature-title{

    font-size:32px;

    font-weight:700;

    margin-bottom:14px;
}

/* DESC */

.feature-desc{

    font-size:15px;

    line-height:1.8;

    margin-bottom:24px;
}

/* BUTTON */

.feature-btn{

    display:inline-block;

    padding:13px 28px;

    border-radius:14px;

    background:white;

    color:black;

    text-decoration:none;

    font-weight:700;

    transition:0.3s;

    width:fit-content;
}

.feature-btn:hover{

    background:#e2e8f0;

    color:black;

    text-decoration:none;
}

/* COLORS */

.blue{
    background:linear-gradient(135deg,#3b82f6,#1d4ed8);
}

.green{
    background:linear-gradient(135deg,#10b981,#059669);
}

.orange{
    background:linear-gradient(135deg,#f59e0b,#ea580c);
}

.purple{
    background:linear-gradient(135deg,#9333ea,#7e22ce);
}

.pink{
    background:linear-gradient(135deg,#ec4899,#db2777);
}

/* FEEDBACK SECTION */

.feedback-section{

    margin-top:50px;

    background:rgba(15,23,42,0.82);

    border-radius:28px;

    padding:35px;

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(12px);
}

/* FEEDBACK TITLE */

.feedback-title{

    color:white;

    font-size:32px;

    font-weight:700;

    margin-bottom:25px;
}

/* FEEDBACK GRID */

.feedback-grid{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:20px;
}

/* FEEDBACK CARD */

.feedback-card{

    background:rgba(255,255,255,0.05);

    border-radius:18px;

    padding:22px;

    color:white;
}

/* FEEDBACK TEXT */

.feedback-text{

    color:#cbd5e1;

    line-height:1.8;

    font-size:16px;
}

/* TABLET */

@media(max-width:1100px){

    .feature-grid{

        grid-template-columns:repeat(2,1fr);
    }

    .feedback-grid{

        grid-template-columns:1fr;
    }
}

/* MOBILE */

@media(max-width:768px){

    .dashboard-wrapper{

        padding:25px 15px;
    }

    .feature-grid{

        grid-template-columns:1fr;
    }

    .section-title{

        font-size:30px;

        margin-bottom:25px;
    }

    .feature-card{

        padding:25px;

        min-height:auto;
    }

    .feature-title{

        font-size:28px;
    }

    .feedback-title{

        font-size:26px;
    }

    .feedback-section{

        padding:25px 20px;
    }
}

</style>

<div class="dashboard-wrapper">

    <div class="dashboard-container">

        <!-- TITLE -->

        <div class="section-title">

            ⚡ Admin Features

        </div>

        <!-- FEATURES -->

        <div class="feature-grid">

            <!-- QUIZZES -->

            <div class="feature-card blue">

                <div>

                    <div class="feature-icon">
                        📝
                    </div>

                    <div class="feature-title">
                        Quizzes
                    </div>

                    <div class="feature-desc">

                        Create and manage all online quiz exams.

                    </div>

                </div>

                <a href="{{ route('tests.index') }}"
                   class="feature-btn">

                    Open

                </a>

            </div>

            <!-- QUESTIONS -->

            <div class="feature-card green">

                <div>

                    <div class="feature-icon">
                        ❓
                    </div>

                    <div class="feature-title">
                        Questions
                    </div>

                    <div class="feature-desc">

                        Add MCQ questions with answers and marks.

                    </div>

                </div>

                <a href="{{ route('questions.index') }}"
                   class="feature-btn">

                    Open

                </a>

            </div>

            <!-- USERS -->

            <div class="feature-card orange">

                <div>

                    <div class="feature-icon">
                        👨‍🎓
                    </div>

                    <div class="feature-title">
                        Users
                    </div>

                    <div class="feature-desc">

                        Manage all students and admin accounts.

                    </div>

                </div>

                <a href="{{ route('users.index') }}"
                   class="feature-btn">

                    Open

                </a>

            </div>

            <!-- RESULTS -->

            <div class="feature-card purple">

                <div>

                    <div class="feature-icon">
                        📊
                    </div>

                    <div class="feature-title">
                        Results
                    </div>

                    <div class="feature-desc">

                        Track reports, scores and analytics.

                    </div>

                </div>

                <a href="{{ route('results.index') }}"
                   class="feature-btn">

                    Open

                </a>

            </div>

            <!-- TOPICS -->

            <div class="feature-card pink">

                <div>

                    <div class="feature-icon">
                        📚
                    </div>

                    <div class="feature-title">
                        Topics
                    </div>

                    <div class="feature-desc">

                        Manage quiz categories and subjects.

                    </div>

                </div>

                <a href="{{ route('topics.index') }}"
                   class="feature-btn">

                    Open

                </a>

            </div>

        </div>

        <!-- FEEDBACK SECTION -->

        <div class="feedback-section">

            <div class="feedback-title">

                ⭐ Student Feedback

            </div>

            <div class="feedback-grid">

                <div class="feedback-card">

                    <div class="feedback-text">

                        Amazing dashboard UI and smooth quiz experience.

                    </div>

                </div>

                <div class="feedback-card">

                    <div class="feedback-text">

                        Very easy to use and fully responsive layout.

                    </div>

                </div>

                <div class="feedback-card">

                    <div class="feedback-text">

                        Quiz management and result system works perfectly.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
