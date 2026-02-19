<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    protected $fillable = ['college'];

    // One college has many programs
    public function programs()
    {
        return $this->hasMany(Program::class);
    }

    // One college has many student records
    public function studentRecords()
    {
        return $this->hasMany(StudentRecord::class);
    }
}