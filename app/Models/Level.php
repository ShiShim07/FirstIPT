<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $fillable = ['level'];

    // Level has many student records
    public function studentRecords()
    {
        return $this->hasMany(StudentRecord::class);
    }
}