<?php

namespace Database\Seeders;

use App\Models\StudentRecord;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentParentsTableSeeder extends Seeder
{
    /** Create one demo parent login per NUML-seeded student, without replacing manual links. */
    public function run()
    {
        $password = Hash::make('cj');

        StudentRecord::with('user')
            ->whereHas('user', function ($query) {
                $query->where('code', 'like', 'NUML-%')->where('user_type', 'student')->whereNull('deleted_at');
            })
            ->orderBy('id')
            ->chunkById(100, function ($students) use ($password) {
                foreach ($students as $student) {
                    $code = 'NUML-PARENT-'.substr($student->user->code, 5);
                    $parent = User::withTrashed()->firstOrNew(['code' => $code]);
                    if ($parent->exists && $parent->trashed()) {
                        continue;
                    }

                    $firstName = Str::slug(explode(' ', trim($student->user->name))[0], '_');
                    $usernameBase = 'parent_'.$firstName;
                    $username = $usernameBase;
                    $suffix = 2;
                    while (User::withTrashed()->where('username', $username)->where('code', '<>', $code)->exists()) {
                        $username = $usernameBase.$suffix++;
                    }

                    $parent->fill([
                        'name' => 'Parent of '.$student->user->name,
                        'username' => $username,
                        'email' => strtolower($code).'@numl.example.test',
                        'user_type' => 'parent',
                        'password' => $password,
                    ]);
                    $parent->save();

                    // Preserve an administrator's existing parent assignment when rerunning.
                    $linkedParentCode = (string) optional($student->my_parent)->code;
                    if (!$student->my_parent_id || strpos($linkedParentCode, 'NUML-PARENT-') === 0) {
                        $student->my_parent_id = $parent->id;
                        $student->save();
                    }
                }
            });
    }
}
