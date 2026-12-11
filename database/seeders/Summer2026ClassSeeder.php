<?php

namespace Database\Seeders;

use App\Models\ClassType;
use App\Models\MyClass;
use App\Models\Section;
use App\Models\StudentRecord;
use Database\Seeders\Support\NumlSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Small sample roster for the Summer 2026 CS class. */
class Summer2026ClassSeeder extends Seeder
{
    const STUDENTS = [
        'Amina Khan', 'Bilal Ahmed', 'Hira Malik', 'Usman Shah', 'Zainab Raza',
    ];

    public function run()
    {
        $department = ClassType::where('code', 'CS')->firstOrFail();
        $class = MyClass::firstOrCreate([
            'class_type_id' => $department->id,
            'name' => 'Summer 2026',
        ]);
        $section = Section::firstOrCreate([
            'my_class_id' => $class->id,
            'name' => 'A',
        ], ['active' => 1]);

        foreach (self::STUDENTS as $index => $name) {
            $number = $index + 1;
            $code = sprintf('NUML-SUMMER-2026-CS-A-%03d', $number);
            $user = NumlSeedData::seedUser($code, $name, 'student', Hash::make('cj'));
            if ($user->trashed()) {
                continue;
            }

            StudentRecord::firstOrCreate(['user_id' => $user->id], [
                'my_class_id' => $class->id,
                'section_id' => $section->id,
                'session' => 'Summer 2026',
                'adm_no' => sprintf('SUMMER-2026-CS-A-%03d', $number),
                'year_admitted' => '2026',
                'grad' => 0,
            ]);
        }
    }
}
