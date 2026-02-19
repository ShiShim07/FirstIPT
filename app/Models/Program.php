<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = ['program', 'college_id'];

    // Program belongs to a college
    public function college()
    {
        return $this->belongsTo(College::class);
    }

    // Program has many student records
    public function studentRecords()
    {
        return $this->hasMany(StudentRecord::class);
    }

    // Program belongs to many students (via student_records)
    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_records', 'program_id', 'student_id');
    }
}