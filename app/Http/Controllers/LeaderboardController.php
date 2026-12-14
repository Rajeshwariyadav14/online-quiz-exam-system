<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $leaderboard = Result::select('user_id', 
                DB::raw('SUM(score) as total_score'), 
                DB::raw('AVG(percentage) as avg_percentage'), 
                DB::raw('COUNT(*) as total_tests'))
            ->groupBy('user_id')
            ->with('user')
            ->orderBy('avg_percentage', 'desc')
            ->orderBy('total_score', 'desc')
            ->take(50)
            ->get();

        return view('leaderboard.index', compact('leaderboard'));
    }
}
