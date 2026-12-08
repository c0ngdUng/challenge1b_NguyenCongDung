<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['teacher1', 'Nguyễn Minh Anh', 'teacher', '0901000001'],
            ['teacher2', 'Trần Hoàng Nam', 'teacher', '0901000002'],
            ['student1', 'Lê Thảo Linh', 'student', '0902000001'],
            ['student2', 'Phạm Đức Huy', 'student', '0902000002'],
        ] as [$username, $name, $role, $phone]) {
            // Re-running preserves existing accounts and changed passwords.
            User::firstOrCreate(['username' => $username], [
                'name' => $name, 'email' => $username.'@example.com',
                'phone' => $phone, 'role' => $role, 'password' => '123456a@A',
            ]);
        }
    }
}
