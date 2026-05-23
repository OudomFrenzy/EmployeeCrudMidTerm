<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();

        $totalSalary = Employee::sum('salary');

        $avgSalary = $totalEmployees > 0
            ? $totalSalary / $totalEmployees
            : 0;

        return view('dashboard', compact(
            'totalEmployees',
            'totalSalary',
            'avgSalary'
        ));
    }
}