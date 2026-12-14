@extends('layouts.master')

@section('content')

<h3 class="page-title">
    Edit Question
</h3>

<form method="POST" action="{{ route('questions.update', $question->id) }}">

    @csrf
    @method('PUT')

    <div class="panel panel-default">

        <div class="panel-heading">
            Edit
        </div>

        <div class="panel-body">

            {{-- TEST SELECT --}}
            <div class="row">

                <div class="col-xs-12 form-group">

                    <label for="test_id" class="control-label">
                        Select Test
                    </label>

                    <select
                        name="test_id"
                        id="test_id"
                        class="form-control"
                        required
                    >

                        <option value="">
                            -- Select Test --
                        </option>

                        @foreach($tests as $test)

                            <option
                                value="{{ $test->id }}"
                                {{ old('test_id', $question->test_id) == $test->id ? 'selected' : '' }}
                            >

                                {{ $test->title }}

                            </option>

                        @endforeach

                    </select>

                    @error('test_id')

                        <p class="help-block text-danger">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>


            {{-- QUESTION --}}
            <div class="row">

                <div class="col-xs-12 form-group">

                    <label for="question" class="control-label">
                        Question
                    </label>

                    <textarea
                        name="question"
                        id="question"
                        class="form-control"
                        rows="5"
                        required
                    >{{ old('question', $question->question) }}</textarea>

                    @error('question')

                        <p class="help-block text-danger">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>


            {{-- SCORE --}}
            <div class="row">

                <div class="col-xs-12 form-group">

                    <label for="score" class="control-label">
                        Score
                    </label>

                    <input
                        type="number"
                        name="score"
                        id="score"
                        class="form-control"
                        value="{{ old('score', $question->score) }}"
                        min="1"
                    >

                    @error('score')

                        <p class="help-block text-danger">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>


            {{-- EXPLANATION --}}
            <div class="row">

                <div class="col-xs-12 form-group">

                    <label for="explanation" class="control-label">
                        Explanation
                    </label>

                    <textarea
                        name="explanation"
                        id="explanation"
                        class="form-control"
                        rows="4"
                    >{{ old('explanation', $question->explanation) }}</textarea>

                    @error('explanation')

                        <p class="help-block text-danger">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>

        </div>

    </div>


    <button type="submit" class="btn btn-danger">
        Update
    </button>

</form>

@stop
