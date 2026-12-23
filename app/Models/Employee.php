<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'employee_code',
        'name',
        'phone',
        'designation',
        'joining_date',
        'status',
    ];
}
