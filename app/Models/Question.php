<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/*
|--------------------------------------------------------------------------
| IMPORT MODELS
|--------------------------------------------------------------------------
*/

use App\Models\Test;
use App\Models\QuestionsOption;

class Question extends Model
{
    use SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'questions';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'question',
        'test_id',
        'score',
        'explanation',

    ];

    /*
    |--------------------------------------------------------------------------
    | DATES
    |--------------------------------------------------------------------------
    */

    protected $dates = [

        'deleted_at',
        'created_at',
        'updated_at',

    ];

    /*
    |--------------------------------------------------------------------------
    | TEST RELATION
    |--------------------------------------------------------------------------
    */

    public function test()
    {
        return $this->belongsTo(

            Test::class,

            'test_id'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONS RELATION
    |--------------------------------------------------------------------------
    */

    public function options()
    {
        return $this->hasMany(

            QuestionsOption::class,

            'question_id'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | CORRECT OPTION
    |--------------------------------------------------------------------------
    */

    public function correctOption()
    {
        return $this->hasOne(

            QuestionsOption::class,

            'question_id'

        )->where('correct', 1);
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL OPTIONS
    |--------------------------------------------------------------------------
    */

    public function totalOptions()
    {
        return $this->options()->count();
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK HAS EXPLANATION
    |--------------------------------------------------------------------------
    */

    public function hasExplanation()
    {
        return !empty($this->explanation);
    }

    /*
    |--------------------------------------------------------------------------
    | GET CORRECT ANSWER
    |--------------------------------------------------------------------------
    */

    public function getCorrectAnswerAttribute()
    {
        return $this->options()

                    ->where('correct', 1)

                    ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK HAS OPTIONS
    |--------------------------------------------------------------------------
    */

    public function hasOptions()
    {
        return $this->options()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | QUESTION STATUS
    |--------------------------------------------------------------------------
    */

    public function getStatusAttribute()
    {
        if ($this->hasOptions()) {

            return 'Ready';
        }

        return 'No Options';
    }
}