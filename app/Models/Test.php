<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/*
|--------------------------------------------------------------------------
| IMPORT MODELS
|--------------------------------------------------------------------------
*/

use App\Models\Question;
use App\Models\Result;
use App\Models\User;

class Test extends Model
{
    use SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'tests';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'title',
        'description',
        'duration',
        'user_id',
        'required_test_id',
        'is_second_round',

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
    | QUESTIONS RELATION
    |--------------------------------------------------------------------------
    */

    public function questions()
    {
        return $this->hasMany(

            Question::class,

            'test_id'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESULTS RELATION
    |--------------------------------------------------------------------------
    */

    public function results()
    {
        return $this->hasMany(
            Result::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | USER RELATION
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL QUESTIONS
    |--------------------------------------------------------------------------
    */

    public function totalQuestions()
    {
        return $this->questions()->count();
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL MARKS
    |--------------------------------------------------------------------------
    */

    public function totalMarks()
    {
        return $this->questions()->sum('score');
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK HAS QUESTIONS
    |--------------------------------------------------------------------------
    */

    public function hasQuestions()
    {
        return $this->questions()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | GET FORMATTED DURATION
    |--------------------------------------------------------------------------
    */

    public function formattedDuration()
    {
        return $this->duration . ' Minutes';
    }

    /*
    |--------------------------------------------------------------------------
    | PASSING PERCENTAGE
    |--------------------------------------------------------------------------
    */

    public function passingPercentage()
    {
        return 40;
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS ATTRIBUTE
    |--------------------------------------------------------------------------
    */

    public function getStatusAttribute()
    {
        return $this->hasQuestions()
            ? 'Ready'
            : 'No Questions';
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVE SCOPE
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /*
    |--------------------------------------------------------------------------
    | REQUIRED TEST RELATION
    |--------------------------------------------------------------------------
    */

    public function requiredTest()
    {
        return $this->belongsTo(Test::class, 'required_test_id');
    }

    /*
    |--------------------------------------------------------------------------
    | NEXT ROUND TESTS RELATION
    |--------------------------------------------------------------------------
    */

    public function nextRoundTests()
    {
        return $this->hasMany(Test::class, 'required_test_id');
    }
}