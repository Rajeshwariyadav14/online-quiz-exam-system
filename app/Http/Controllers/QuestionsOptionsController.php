<?php

namespace App\Http\Controllers;

use App\QuestionsOption;
use App\Question;
use Illuminate\Http\Request;
use App\Http\Requests\StoreQuestionsOptionsRequest;
use App\Http\Requests\UpdateQuestionsOptionsRequest;

class QuestionsOptionsController extends Controller
{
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
        $questions_options = QuestionsOption::with('question')->latest()->get();

        return view('questions_options.index', compact('questions_options'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $questions = Question::pluck('question', 'id');

        return view('questions_options.create', compact('questions'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(StoreQuestionsOptionsRequest $request)
    {
        QuestionsOption::create([

            'question_id' => $request->question_id,

            'option' => $request->option,

            'correct' => $request->correct ? 1 : 0,

        ]);

        return redirect()
            ->route('questions_options.index')
            ->with('success', 'Option Added Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $questions_option = QuestionsOption::findOrFail($id);

        $questions = Question::pluck('question', 'id');

        return view(
            'questions_options.edit',
            compact('questions_option', 'questions')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(UpdateQuestionsOptionsRequest $request, $id)
    {
        $questions_option = QuestionsOption::findOrFail($id);

        $questions_option->update([

            'question_id' => $request->question_id,

            'option' => $request->option,

            'correct' => $request->correct ? 1 : 0,

        ]);

        return redirect()
            ->route('questions_options.index')
            ->with('success', 'Option Updated Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $questions_option = QuestionsOption::findOrFail($id);

        return view(
            'questions_options.show',
            compact('questions_option')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $questions_option = QuestionsOption::findOrFail($id);

        $questions_option->delete();

        return redirect()
            ->route('questions_options.index')
            ->with('success', 'Option Deleted Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | MASS DELETE
    |--------------------------------------------------------------------------
    */

    public function massDestroy(Request $request)
    {
        if ($request->ids) {

            $entries = QuestionsOption::whereIn(
                'id',
                $request->ids
            )->get();

            foreach ($entries as $entry) {

                $entry->delete();
            }
        }

        return response()->json([
            'success' => true
        ]);
    }
}