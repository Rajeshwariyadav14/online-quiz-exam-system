<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\User;
use App\Models\Question;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $tests = Test::latest()->get();

        $questionsCount = Question::count();

        $usersCount = User::count();

        $totalQuizzes = Test::count();

        $averageScore = 0;

        return view('admin.dashboard', compact(
            'tests',
            'questionsCount',
            'usersCount',
            'totalQuizzes',
            'averageScore'
        ));
    }
}