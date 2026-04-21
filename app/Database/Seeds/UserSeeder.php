<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'     => 'Administrator',
                'username' => 'admin@gmail.com',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role'     => 'admin'
            ],
            [
                'name'     => 'Nella',
                'username' => 'aldi@gmail.com',
                'password' => password_hash('owner123', PASSWORD_BCRYPT),
                'role'     => 'owner'
            ]
        ];

        // Simple Queries
        $this->db->table('users')->insertBatch($data);
    }
}