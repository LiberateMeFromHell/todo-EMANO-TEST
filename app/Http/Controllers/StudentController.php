<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        $students = Student::orderBy('lastname', 'asc')->limit(10)->get();
        
        return view('students.index', compact('students'));
    }

    public function show($id){
        $student = Student::find($id);

        if($student){
            return response()->json($student);
        }else{
            return response()->json([
                "message"=>"Student not found"
            ],404);
        }
    }

}