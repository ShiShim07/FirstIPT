<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\College;
use App\Models\Program;
use App\Models\Level;
use App\Models\Adviser;
use App\Models\Student;
use App\Models\StudentRecord;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Colleges
        $engineering = College::create(['college' => 'Engineering']);
        $business    = College::create(['college' => 'Business']);

        // Seed Programs
        $cs   = Program::create(['program' => 'Computer Science',  'college_id' => $engineering->id]);
        $civil = Program::create(['program' => 'Civil Engineering', 'college_id' => $engineering->id]);
        $mktg  = Program::create(['program' => 'Marketing',         'college_id' => $business->id]);

        // Seed Levels
        $firstYear  = Level::create(['level' => '1st Year']);
        $secondYear = Level::create(['level' => '2nd Year']);

        // Seed Advisers
        $smith = Adviser::create(['firstname' => 'John', 'lastname' => 'Smith']);
        $lee   = Adviser::create(['firstname' => 'Anna', 'lastname' => 'Lee']);

        // Seed Students
        $jane = Student::create(['student_number' => '2026001', 'firstname' => 'Jane', 'lastname' => 'Doe']);
        $mark = Student::create(['student_number' => '2026002', 'firstname' => 'Mark', 'lastname' => 'Tan']);
        $lily = Student::create(['student_number' => '2026003', 'firstname' => 'Lily', 'lastname' => 'Cruz']);

        // Seed Student Records
        StudentRecord::create([
            'student_id'  => $jane->id,
            'college_id'  => $engineering->id,
            'program_id'  => $cs->id,
            'level_id'    => $firstYear->id,
            'advisers_id' => $smith->id,
        ]);

        StudentRecord::create([
            'student_id'  => $mark->id,
            'college_id'  => $engineering->id,
            'program_id'  => $civil->id,
            'level_id'    => $firstYear->id,
            'advisers_id' => $smith->id,
        ]);

        StudentRecord::create([
            'student_id'  => $lily->id,
            'college_id'  => $business->id,
            'program_id'  => $mktg->id,
            'level_id'    => $secondYear->id,
            'advisers_id' => $lee->id,
        ]);
    }
}