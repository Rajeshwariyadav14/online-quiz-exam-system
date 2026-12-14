<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// =====================================================
// IMPORT MODELS
// =====================================================

use App\Models\User;
use App\Models\Test;

class Result extends Model
{
    use SoftDeletes;

    // =====================================================
    // TABLE NAME
    // =====================================================

    protected $table = 'results';


    // =====================================================
    // PRIMARY KEY
    // =====================================================

    protected $primaryKey = 'id';


    // =====================================================
    // MASS ASSIGNABLE FIELDS
    // =====================================================

    protected $fillable = [

        'user_id',

        'test_id',

        'score',

        'total_questions',

        'percentage',

        'status',

        'date',

    ];


    // =====================================================
    // TYPE CASTING
    // =====================================================

    protected $casts = [

        'score'           => 'integer',

        'total_questions' => 'integer',

        'percentage'      => 'float',

        'date'            => 'datetime',

        'created_at'      => 'datetime',

        'updated_at'      => 'datetime',

        'deleted_at'      => 'datetime',

    ];


    // =====================================================
    // HIDDEN FIELDS
    // =====================================================

    protected $hidden = [

        // add hidden fields if needed

    ];


    // =====================================================
    // APPENDED ATTRIBUTES
    // =====================================================

    protected $appends = [

        'formatted_percentage',

    ];


    // =====================================================
    // USER RELATION
    // =====================================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    // =====================================================
    // TEST RELATION
    // =====================================================

    public function test()
    {
        return $this->belongsTo(Test::class);
    }


    // =====================================================
    // CHECK PASSED
    // =====================================================

    public function isPassed()
    {
        return $this->status === 'PASS';
    }


    // =====================================================
    // CHECK FAILED
    // =====================================================

    public function isFailed()
    {
        return $this->status === 'FAIL';
    }


    // =====================================================
    // FORMATTED PERCENTAGE
    // =====================================================

    public function formattedPercentage()
    {
        return number_format(
            $this->percentage,
            2
        ) . '%';
    }


    // =====================================================
    // ACCESSOR
    // =====================================================

    public function getFormattedPercentageAttribute()
    {
        return number_format(
            $this->percentage,
            2
        ) . '%';
    }


    // =====================================================
    // STATUS BADGE
    // =====================================================

    public function statusBadge()
    {
        if ($this->status === 'PASS') {

            return 'success';
        }

        return 'danger';
    }


    // =====================================================
    // STATUS COLOR
    // =====================================================

    public function statusColor()
    {
        return $this->status === 'PASS'
            ? 'green'
            : 'red';
    }


    // =====================================================
    // RESULT SUMMARY
    // =====================================================

    public function summary()
    {
        return

            $this->score .

            ' / ' .

            $this->total_questions .

            ' (' .

            $this->formattedPercentage() .

            ')';
    }
}