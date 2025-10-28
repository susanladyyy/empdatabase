<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'nik', 'name', 'gender', 'email', 'position', 'department', 'salary', 'joinDate', 'maritalStatus',
        'employmentStatus', 'photo'
    ];
}
