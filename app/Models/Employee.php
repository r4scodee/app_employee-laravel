<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'division_id',
        'number',
        'name',
        'gender',
        'birth_place',
        'birth_date',
        'phone',
        'address',
        'picture',
        'created_at',
        'update_at'
    ];
}
