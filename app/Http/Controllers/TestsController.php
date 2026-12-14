<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\Result;

class TestsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTOR
    |--------------------------------------------------------------------------
    */

    public function __construct()
    {
        $this->middleware('auth');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW ALL QUIZZES
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $tests = Test::with('questions')
            ->latest()
            ->get();

        return view('tests.index', compact('tests'));
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW CREATE FORM
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $tests = Test::all();
        return view('tests.create', compact('tests'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE QUIZ
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'title'       => 'required|max:255',

            'description' => 'required',

            'duration'    => 'required|integer|min:1',

            'required_test_id' => 'nullable|exists:tests,id',

            'is_second_round'  => 'nullable|boolean',

        ]);

        $duration = $request->has('is_second_round') ? 10 : $request->duration;

        Test::create([

            'title'       => $request->title,

            'description' => $request->description,

            'duration'    => $duration,

            'user_id'     => auth()->id(),

            'required_test_id' => $request->required_test_id,

            'is_second_round' => $request->has('is_second_round'),

        ]);

        return redirect()
            ->route('tests.index')
            ->with('success', 'Quiz Added Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | QUIZ INSTRUCTIONS
    |--------------------------------------------------------------------------
    */

    public function instructions($id)
    {
        $test = Test::with('questions')->findOrFail($id);

        if ($test->required_test_id) {
            $passedRequired = Result::where('user_id', auth()->id())
                ->where('test_id', $test->required_test_id)
                ->where('status', 'PASS')
                ->exists();

            if (!$passedRequired) {
                return redirect()
                    ->route('dashboard')
                    ->with('error', 'You must pass the prerequisite quiz first.');
            }
        }

        $alreadyAttempted = Result::where('user_id', auth()->id())
            ->where('test_id', $test->id)
            ->exists();

        if ($alreadyAttempted) {

            return redirect()
                ->route('results.index')
                ->with('error', 'You already attempted this quiz.');
        }

        return view('tests.instructions', compact('test'));
    }

    /*
    |--------------------------------------------------------------------------
    | START QUIZ
    |--------------------------------------------------------------------------
    */

    public function start($id)
    {
        $test = Test::with('questions.options')
            ->findOrFail($id);

        if ($test->required_test_id) {
            $passedRequired = Result::where('user_id', auth()->id())
                ->where('test_id', $test->required_test_id)
                ->where('status', 'PASS')
                ->exists();

            if (!$passedRequired) {
                return redirect()
                    ->route('dashboard')
                    ->with('error', 'You must pass the prerequisite quiz first.');
            }
        }

        $attemptCount = Result::where('user_id', auth()->id())
            ->where('test_id', $test->id)
            ->count();

        if (request('round') == 2) {
            // If they are starting round 2, they must have exactly 1 attempt (the first round)
            // and they shouldn't exceed 1 attempt.
            if ($attemptCount >= 2) {
                return redirect()->route('results.index')->with('error', 'You have already attempted the second round.');
            }
        } else {
            // Normal first round attempt
            if ($attemptCount > 0) {
                return redirect()->route('results.index')->with('error', 'You already attempted this quiz.');
            }
        }

        $test->questions = $test->questions->shuffle();

        if ($test->is_second_round || request('round') == 2) {
            $test->questions = $test->questions->take(15);
        }

        return view('tests.start', compact('test'));
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMIT QUIZ
    |--------------------------------------------------------------------------
    */

    public function submit(Request $request, $id)
    {
        $test = Test::with('questions.options')
            ->findOrFail($id);

        $attemptCount = Result::where('user_id', auth()->id())
            ->where('test_id', $test->id)
            ->count();

        if ($request->has('is_round_2')) {
            if ($attemptCount >= 2) {
                return redirect()->route('results.index')->with('error', 'You have already attempted the second round.');
            }
        } else {
            if ($attemptCount > 0) {
                return redirect()->route('results.index')->with('error', 'You already attempted this quiz.');
            }
        }

        $score = 0;

        $isRound2 = $test->is_second_round || $request->has('is_round_2');
        $totalQuestions = $isRound2 ? 15 : $test->questions->count();

        foreach ($test->questions as $question) {

            $selectedAnswer = $request->answers[$question->id] ?? null;

            foreach ($question->options as $option) {

                if (
                    $option->id == $selectedAnswer &&
                    $option->correct == 1
                ) {

                    $score++;
                }
            }
        }

        $percentage = 0;

        if ($totalQuestions > 0) {

            $percentage = round(
                ($score / $totalQuestions) * 100,
                2
            );
        }

        $status = $percentage >= 50
            ? 'PASS'
            : 'FAIL';

        $result = Result::create([

            'user_id'         => auth()->id(),

            'test_id'         => $test->id,

            'score'           => $score,

            'total_questions' => $totalQuestions,

            'percentage'      => $percentage,

            'status'          => $status,

            'date'            => now(),

        ]);

        return redirect()
            ->route('results.show', $result->id)
            ->with('success', 'Quiz Submitted Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW SINGLE QUIZ
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $test = Test::with('questions')
            ->findOrFail($id);

        return view('tests.show', compact('test'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT QUIZ
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $test = Test::findOrFail($id);
        $tests = Test::where('id', '!=', $id)->get();

        return view('tests.edit', compact('test', 'tests'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE QUIZ
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([

            'title'       => 'required|max:255',

            'description' => 'required',

            'duration'    => 'required|integer|min:1',

            'required_test_id' => 'nullable|exists:tests,id',

            'is_second_round'  => 'nullable|boolean',

        ]);

        $test = Test::findOrFail($id);

        $duration = $request->has('is_second_round') ? 10 : $request->duration;

        $test->update([

            'title'       => $request->title,

            'description' => $request->description,

            'duration'    => $duration,

            'required_test_id' => $request->required_test_id,

            'is_second_round' => $request->has('is_second_round'),

        ]);

        return redirect()
            ->route('tests.index')
            ->with('success', 'Quiz Updated Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE QUIZ
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $test = Test::findOrFail($id);

        $test->delete();

        return redirect()
            ->route('tests.index')
            ->with('success', 'Quiz Deleted Successfully');
    }
}