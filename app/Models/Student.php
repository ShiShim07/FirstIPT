<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['student_number', 'firstname', 'lastname'];

    // One student has one student record
    public function studentRecord()
    {
        return $this->hasOne(StudentRecord::class);
    }

    // Student belongs to many programs (via student_records)
    public function programs()
    {
        return $this->belongsToMany(Program::class, 'student_records', 'student_id', 'program_id');
    }
}