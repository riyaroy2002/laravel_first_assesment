<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class SalaryReportController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::all(); // collection

        $total = $employees->sum('salary');
        $average = $employees->avg('salary');

        $threshold = (float) $request->query('threshold', 30000);
        $filtered = $employees->filter(fn($e) => $e->salary > $threshold);

        $names = $employees->pluck('name');

        return view('salary.report', compact('employees','total','average','filtered','names','threshold'));
    }
}
