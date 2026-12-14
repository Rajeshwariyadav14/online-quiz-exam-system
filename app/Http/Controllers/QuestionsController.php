<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Question;
use App\Models\QuestionsOption;
use App\Models\Test;

class QuestionsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTOR
    |--------------------------------------------------------------------------
    */

    public function __construct()
    {
        $this->middleware('admin');
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $questions = Question::with('test')
            ->latest()
            ->get();

        return view(
            'questions.index',
            compact('questions')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $tests = Test::latest()->get();

        return view(
            'questions.create',
            compact('tests')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'question'    => 'required|string',

            'test_id'     => 'required|exists:tests,id',

            'score'       => 'nullable|numeric',

            'option1'     => 'required|string',

            'option2'     => 'required|string',

            'option3'     => 'required|string',

            'option4'     => 'required|string',

            'correct'     => 'required',

            'explanation' => 'nullable|string',

        ]);

        /*
        |--------------------------------------------------------------------------
        | CREATE QUESTION
        |--------------------------------------------------------------------------
        */

        $question = Question::create([

            'question'    => $request->question,

            'test_id'     => $request->test_id,

            'score'       => $request->score ?? 1,

            'explanation' => $request->explanation,

        ]);

        /*
        |--------------------------------------------------------------------------
        | SAVE OPTIONS
        |--------------------------------------------------------------------------
        */

        $options = [

            'option1' => $request->option1,

            'option2' => $request->option2,

            'option3' => $request->option3,

            'option4' => $request->option4,

        ];

        foreach ($options as $key => $value) {

            QuestionsOption::create([

                'question_id' => $question->id,

                'option'      => $value,

                'correct'     => $request->correct == $key ? 1 : 0,

            ]);
        }

        return redirect()
            ->route('questions.index')
            ->with(
                'success',
                'Question Added Successfully'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $question = Question::with([
            'options',
            'test'
        ])->findOrFail($id);

        return view(
            'questions.show',
            compact('question')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $question = Question::with('options')
            ->findOrFail($id);

        $tests = Test::latest()->get();

        return view(
            'questions.edit',
            compact(
                'question',
                'tests'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([

            'question'    => 'required|string',

            'test_id'     => 'required|exists:tests,id',

            'score'       => 'nullable|numeric',

            'option1'     => 'required|string',

            'option2'     => 'required|string',

            'option3'     => 'required|string',

            'option4'     => 'required|string',

            'correct'     => 'required',

            'explanation' => 'nullable|string',

        ]);

        $question = Question::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | UPDATE QUESTION
        |--------------------------------------------------------------------------
        */

        $question->update([

            'question'    => $request->question,

            'test_id'     => $request->test_id,

            'score'       => $request->score ?? 1,

            'explanation' => $request->explanation,

        ]);

        /*
        |--------------------------------------------------------------------------
        | DELETE OLD OPTIONS
        |--------------------------------------------------------------------------
        */

        QuestionsOption::where(
            'question_id',
            $question->id
        )->delete();

        /*
        |--------------------------------------------------------------------------
        | SAVE NEW OPTIONS
        |--------------------------------------------------------------------------
        */

        $options = [

            'option1' => $request->option1,

            'option2' => $request->option2,

            'option3' => $request->option3,

            'option4' => $request->option4,

        ];

        foreach ($options as $key => $value) {

            QuestionsOption::create([

                'question_id' => $question->id,

                'option'      => $value,

                'correct'     => $request->correct == $key ? 1 : 0,

            ]);
        }

        return redirect()
            ->route('questions.index')
            ->with(
                'success',
                'Question Updated Successfully'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $question = Question::findOrFail($id);

        QuestionsOption::where(
            'question_id',
            $question->id
        )->delete();

        $question->delete();

        return redirect()
            ->route('questions.index')
            ->with(
                'success',
                'Question Deleted Successfully'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | MASS DELETE
    |--------------------------------------------------------------------------
    */

    public function massDestroy(Request $request)
    {
        if ($request->ids) {

            $questions = Question::whereIn(
                'id',
                $request->ids
            )->get();

            foreach ($questions as $question) {

                QuestionsOption::where(
                    'question_id',
                    $question->id
                )->delete();

                $question->delete();
            }
        }

        return response()->json([

            'success' => true

        ]);
    }
}