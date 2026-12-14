<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Test;
use App\Models\Result;
use App\Models\TestAnswer;
use App\Models\Question;
use App\Models\QuestionsOption;

class ResultsController extends Controller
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
    | SHOW ALL RESULTS
    |--------------------------------------------------------------------------
    */

    public function index()
    {

        // =====================================================
        // ADMIN CAN SEE ALL RESULTS
        // =====================================================

        if (auth()->user()->role_id == 1) {

            $results = Result::with([
                'user',
                'test'
            ])->latest()->get();

        } else {

            // =================================================
            // STUDENT CAN SEE ONLY OWN RESULTS
            // =================================================

            $results = Result::with([
                'user',
                'test'
            ])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        }

        return view(
            'results.index',
            compact('results')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE QUIZ RESULT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {

        // =====================================================
        // VALIDATION
        // =====================================================

        $request->validate([

            'test_id' => 'required|exists:tests,id',

            'answers' => 'required|array',

        ]);


        // =====================================================
        // FIND TEST WITH QUESTIONS
        // =====================================================

        $test = Test::with([
            'questions.options'
        ])->findOrFail($request->test_id);


        // =====================================================
        // PREVENT MULTIPLE ATTEMPTS
        // =====================================================

        $alreadyAttempted = Result::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'test_id',
            $test->id
        )
        ->exists();


        if ($alreadyAttempted) {

            return redirect()
                ->route('results.index')
                ->with(
                    'error',
                    'You already attempted this quiz.'
                );

        }


        // =====================================================
        // SCORE CALCULATION
        // =====================================================

        $score = 0;

        $totalQuestions = $test->questions->count();


        foreach ($request->answers as $question_id => $option_id) {

            // =================================================
            // FIND QUESTION
            // =================================================

            $question = Question::with('options')
                ->find($question_id);


            if (!$question) {

                continue;

            }


            // =================================================
            // FIND CORRECT OPTION
            // =================================================

            $correctOption = $question->options
                ->where('correct', 1)
                ->first();


            // =================================================
            // CHECK ANSWER
            // =================================================

            $isCorrect = 0;


            if (

                $correctOption &&

                $correctOption->id == $option_id

            ) {

                $score++;

                $isCorrect = 1;

            }


            // =================================================
            // SAVE USER ANSWER
            // =================================================

            TestAnswer::create([

                'user_id'     => auth()->id(),

                'test_id'     => $test->id,

                'question_id' => $question_id,

                'option_id'   => $option_id,

                'correct'     => $isCorrect,

            ]);

        }


        // =====================================================
        // CALCULATE PERCENTAGE
        // =====================================================

        $percentage = 0;


        if ($totalQuestions > 0) {

            $percentage =
                ($score / $totalQuestions) * 100;

        }


        // =====================================================
        // PASS / FAIL STATUS
        // =====================================================

        $status = $percentage >= 40
            ? 'PASS'
            : 'FAIL';


        // =====================================================
        // SAVE RESULT
        // =====================================================

        $result = Result::create([

            'user_id'         => auth()->id(),

            'test_id'         => $test->id,

            'score'           => $score,

            'total_questions' => $totalQuestions,

            'percentage'      => $percentage,

            'status'          => $status,

            'date'            => now(),

        ]);


        // =====================================================
        // REDIRECT TO RESULT PAGE
        // =====================================================

        return redirect()
            ->route(
                'results.show',
                $result->id
            )
            ->with(
                'success',
                'Quiz Submitted Successfully!'
            );

    }


    /*
    |--------------------------------------------------------------------------
    | SHOW SINGLE RESULT
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {

        $result = Result::with([
            'test',
            'user'
        ])->findOrFail($id);


        // =====================================================
        // SECURITY CHECK
        // =====================================================

        if (

            auth()->user()->role_id != 1 &&

            $result->user_id != auth()->id()

        ) {

            abort(403);

        }


        // =====================================================
        // GET USER ANSWERS
        // =====================================================

        $answers = TestAnswer::where(
            'test_id',
            $result->test_id
        )
        ->where(
            'user_id',
            $result->user_id
        )
        ->with([
            'question.options',
            'option'
        ])
        ->get();


        return view(
            'results.show',
            compact(
                'result',
                'answers'
            )
        );

    }


    /*
    |--------------------------------------------------------------------------
    | DELETE RESULT
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {

        $result = Result::findOrFail($id);


        // =====================================================
        // DELETE RELATED ANSWERS
        // =====================================================

        TestAnswer::where(
            'test_id',
            $result->test_id
        )
        ->where(
            'user_id',
            $result->user_id
        )
        ->delete();


        // =====================================================
        // DELETE RESULT
        // =====================================================

        $result->delete();


        return redirect()
            ->route('results.index')
            ->with(
                'success',
                'Result Deleted Successfully'
            );

    }

}