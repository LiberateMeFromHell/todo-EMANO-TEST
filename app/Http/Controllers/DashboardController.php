<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Todo;

class DashboardController extends Controller
{
    public function index()
    {
        $totals = [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', true)->count(),
            'inactive_students' => Student::where('status', false)->count(),
            'total_pending' => Todo::where('status', 'Pending')->count(),
            
        ];

        $recentStudents = Student::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.index', compact('totals'));
    }
}
