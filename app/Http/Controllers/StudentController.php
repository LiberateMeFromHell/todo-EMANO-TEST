<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        //$students = Student::all();     // Get all students

        // order by name
        //$students = Student::orderBy('last_name', 'asc')->get();

        // WHERE clause
        //$students = Student::where('status', true)
        //            ->where('course', 'BSIT')       // ->where('age', '>', 10)
        //            ->whereBetween('id', [10, 20])
        //            ->orderBy('last_name', 'desc')
        //            ->get();

        // LIKE
        //$students = Student::where('last_name', 'like', '%a%')
        //            ->orderBy('last_name', 'asc')
        //            ->get();

        // Pagination
        //$students = Student::orderBy('last_name', 'asc')->paginate(5);

        // Get 10 records using limit
        $students = Student::orderBy('last_name', 'asc')->limit(10)->get();

        return view('students.index', compact('students'));
    }

    public function show($id) {
        $student = Student::find($id);

        return view('students.show', compact('student'));
    }
}