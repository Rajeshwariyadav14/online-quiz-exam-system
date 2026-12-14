<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\User;
use App\Models\Question;
use App\Models\Result;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalUsers = User::count();
        $totalTests = Test::count();
        $totalQuestions = Question::count();
        $totalResults = Result::count();

        $passCount = Result::where('status', 'PASS')->count();
        $failCount = Result::where('status', 'FAIL')->count();

        $passPercentage = $totalResults > 0 ? round(($passCount / $totalResults) * 100, 2) : 0;

        $recentResults = Result::with(['user', 'test'])
            ->latest()
            ->take(10)
            ->get();

        return view('reports.index', compact('totalUsers', 'totalTests', 'totalQuestions', 'totalResults', 'passCount', 'failCount', 'passPercentage', 'recentResults'));
    }
}
