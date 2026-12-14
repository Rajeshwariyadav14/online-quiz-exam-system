<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;

    protected $table = 'roles';

    protected $fillable = [

        'title',

    ];

    protected $dates = [

        'deleted_at',

        'created_at',

        'updated_at',

    ];

    // USERS RELATION

    public function users()
    {
        return $this->hasMany(User::class);
    }
}