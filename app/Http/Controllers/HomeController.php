<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Question;
use App\Models\User;
use App\Models\Result;
use App\Models\Test;

class HomeController extends Controller
{
    // =====================================================
    // CONSTRUCTOR
    // =====================================================

    public function __construct()
    {
        $this->middleware('auth');
    }

    // =====================================================
    // HOME DASHBOARD
    // =====================================================

    public function index()
    {
        $user = Auth::user();

        // System-wide counts (mostly for Admin or general context)
        $questionsCount = Question::count();
        $usersCount = User::count();
        $totalQuizzes = Test::count();

        // Student-specific metrics or System-wide averages
        if ($user->role_id != 1) {
            // Student metrics
            $quizzesTaken = Result::where('user_id', $user->id)->count();
            $averageScore = Result::where('user_id', $user->id)->avg('percentage') ?? 0;
            
            // Calculate Rank
            $allUserScores = Result::select('user_id', DB::raw('AVG(percentage) as avg_pct'))
                ->groupBy('user_id')
                ->orderBy('avg_pct', 'desc')
                ->pluck('user_id')
                ->toArray();
            
            $myRank = array_search($user->id, $allUserScores) !== false ? array_search($user->id, $allUserScores) + 1 : '-';
            
            // Badges (Count of passed quizzes)
            $badgesCount = Result::where('user_id', $user->id)->where('status', 'PASS')->count();
            
            // Recent Quizzes of current student
            $recentQuizzes = Result::where('user_id', $user->id)
                ->with('test')
                ->latest()
                ->take(3)
                ->get();
        } else {
            // Admin metrics
            $quizzesTaken = Result::count();
            $averageScore = Result::avg('percentage') ?? 0;
            $myRank = '1';
            $badgesCount = Test::count();
            
            // All recent results for admin
            $recentQuizzes = Result::with('test', 'user')
                ->latest()
                ->take(5)
                ->get();
        }

        // Global top students
        $topStudents = Result::select('user_id', DB::raw('AVG(percentage) as avg_pct'), DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->with('user')
            ->orderBy('avg_pct', 'desc')
            ->orderBy('total_score', 'desc')
            ->take(4)
            ->get();

        // Available tests/quizzes
        $tests = Test::latest()->get();

        $passedTestIds = Result::where('user_id', $user->id)
            ->where('status', 'PASS')
            ->pluck('test_id')
            ->toArray();

        $latestResults = Result::with(['user', 'test'])
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact(
            'questionsCount',
            'usersCount',
            'quizzesTaken',
            'averageScore',
            'myRank',
            'badgesCount',
            'totalQuizzes',
            'tests',
            'passedTestIds',
            'latestResults',
            'recentQuizzes',
            'topStudents'
        ));
    }
}