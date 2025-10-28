<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all();

        return view('welcome', ['employees' => $employees]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create-emp');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:employees,nik',
            'name'=> 'required',
            'gender'=> 'required',
            'email'=> 'required|email',
            'position'=> 'required',
            'department'=> 'required',
            'joinDate'=> 'required|date',
            'maritalStatus'=> 'required',
            'employementStatus'=> 'required',
            'photo'=> 'required',
            'salary'=> 'required|integer|min:0',
            'status'=> 'required',
        ]);

        Employee::create([
            'nik' => $validated['nik'],
            'name'=> $validated['name'],
            'gender'=> $validated['gender'],
            'email'=> $validated['email'],
            'position'=> $validated['position'],
            'department'=> $validated['department'],
            'joinDate'=> $validated['joinDate'],
            'maritalStatus'=> $validated['maritalStatus'],
            'employementStatus'=> $validated['employementStatus'],
            'photo'=> $validated['photo'],
            'salary'=> $validated['salary'],
            'status'=> $validated['status'],
        ]);
        return redirect()->route('dashboard')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:employees,nik',
            'name'=> 'required',
            'gender'=> 'required',
            'email'=> 'required|email',
            'position'=> 'required',
            'department'=> 'required',
            'joinDate'=> 'required|date',
            'maritalStatus'=> 'required',
            'employementStatus'=> 'required',
            'photo'=> 'required',
            'salary'=> 'required|integer|min:0',
            'status'=> 'required',
        ]);

        $employee->update([
            'nik' => $validated['nik'],
            'name'=> $validated['name'],
            'gender'=> $validated['gender'],
            'email'=> $validated['email'],
            'position'=> $validated['position'],
            'department'=> $validated['department'],
            'joinDate'=> $validated['joinDate'],
            'maritalStatus'=> $validated['maritalStatus'],
            'employementStatus'=> $validated['employementStatus'],
            'photo'=> $validated['photo'],
            'salary'=> $validated['salary'],
            'status'=> $validated['status'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('dashboard')->with('success', 'Employee deleted successfully.');
    }
}
