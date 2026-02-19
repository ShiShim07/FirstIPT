<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adviser extends Model
{
    protected $fillable = ['firstname', 'lastname'];

    // One adviser has many student records
    public function studentRecords()
    {
        return $this->hasMany(StudentRecord::class, 'advisers_id');
    }
}