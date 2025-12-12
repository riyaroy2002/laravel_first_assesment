<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::paginate(10);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|max:20',
            'designation' => 'required|max:255',
            'salary' => 'required|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // FIXED VERSION ✔
            $path = $request->file('photo')->store('employees', 'public');
            $data['photo'] = basename($path);
        }

        Employee::create($data);

        return redirect()->route('employees.index')
                         ->with('success', 'Employee added successfully.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|max:20',
            'designation' => 'required|max:255',
            'salary' => 'required|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {

            // Delete old photo
            if ($employee->photo) {
                Storage::disk('public')->delete('employees/' . $employee->photo);
            }

            // Save new
            $path = $request->file('photo')->store('employees', 'public');
            $data['photo'] = basename($path);
        }

        $employee->update($data);

        return redirect()->route('employees.index')
                         ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) {
            Storage::disk('public')->delete('employees/' . $employee->photo);
        }

        $employee->delete();

        return redirect()->route('employees.index')
                         ->with('success', 'Employee deleted.');
    }
}
