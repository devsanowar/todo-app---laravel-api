<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        return Student::latest()->get();
    }

    public function store(Request $request){
        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'class' => $request->class,
        ]);

        return response()->json([
            'message' => 'Student Added Successfully',
            'data' => $student,
        ], 201);
    }

}
