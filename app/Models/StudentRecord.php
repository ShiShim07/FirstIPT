<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRecord extends Model
{
    protected $fillable = ['student_id', 'college_id', 'program_id', 'level_id', 'advisers_id'];

    // Belongs to a student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Belongs to a college
    public function college()
    {
        return $this->belongsTo(College::class);
    }

    // Belongs to a program
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    // Belongs to a level
    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    // Belongs to an adviser
    public function adviser()
    {
        return $this->belongsTo(Adviser::class, 'advisers_id');
    }
}