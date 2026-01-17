<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Classroom;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        $school = School::first();
        $classrooms = Classroom::withCount('students')->get();
        
        return view('landing', compact('school', 'classrooms'));
    }
}
