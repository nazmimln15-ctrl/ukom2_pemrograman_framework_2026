<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create('id_ID'); 

        for ($i = 0; $i < 10; $i++) {
            $data = [
                'username'      => $faker->name,
                'password'  => password_hash('password123', PASSWORD_DEFAULT),
                'nama_lengkap'      => $faker->name,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->table('users')->insert($data);
        }
    }
}
