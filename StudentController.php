<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
     public function index()
    {
        return "Student Controller Works!";
    }

     public function update(Request $request)
    {
        $name = $request->input('name');
        return "Student updated with name: " . $name;
    }
}
