<?php

use App\Models\Employee;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/create', function() {
    $employee = Employee::create([
        'emp_id' => 2,
        'emp_firstname' => 'Maria',
        'emp_lastname' => 'Gonzalo',
        'emp_birth_date' => '1995-09-05',
        'emp_hire_date' => '2012-06-11',
        'salary' => 6700.99
    ]);

    return $employee;
});
