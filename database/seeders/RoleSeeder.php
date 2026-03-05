<?php
namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'code'        => 'WEREWOLF',
                'name'        => 'Werewolf',
                'description' => 'Membunuh pemain lain pada malam hari.',
            ],
            [
                'code'        => 'SEER',
                'name'        => 'Seer',
                'description' => 'Dapat mengecek peran satu pemain setiap malam.',
            ],
            [
                'code'        => 'DOCTOR',
                'name'        => 'Doctor',
                'description' => 'Dapat menyelamatkan satu pemain setiap malam.',
            ],
            [
                'code'        => 'VILLAGER',
                'name'        => 'Villager',
                'description' => 'Tidak memiliki kemampuan khusus.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['code' => $role['code']],
                $role
            );
        }
    }
}
