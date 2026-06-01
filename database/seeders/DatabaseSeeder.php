<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $dataNewAdmin = [
            'nik'       => '123457',
            'name'      => 'Lelly',
            'jeniskelamin'  => 'Perempuan',
            'alamat'        => 'Lakbok',
            'notelepon'     => '081234567890',
            'role'          => 'Admin',
            'email'         => 'lellyardiyanti@gmail.com',
            'password'      =>  bcrypt('123456')
        ];
        User::create($dataNewAdmin);
        
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
    public function signoutadmin(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/loginadmin');
    }
}
