<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\Program;
use App\Models\Level;
use App\Models\Adviser;
use App\Models\Student;
use App\Models\StudentRecord;

class UniversityController extends Controller
{
    public function colleges()
    {
        $colleges = College::all();
        return view('university.colleges', compact('colleges'));
    }

    public function programs()
    {
        // Eager load the college relationship
        $programs = Program::with('college')->get();
        return view('university.programs', compact('programs'));
    }

    public function levels()
    {
        $levels = Level::all();
        return view('university.levels', compact('levels'));
    }

    public function advisers()
    {
        $advisers = Adviser::all();
        return view('university.advisers', compact('advisers'));
    }

    public function students()
    {
        $students = Student::all();
        return view('university.students', compact('students'));
    }

    public function studentRecords()
    {
        // Eager load all relationships for efficiency
        $records = StudentRecord::with(['student', 'program', 'college', 'level', 'adviser'])->get();
        return view('university.student_records', compact('records'));
    }
}