<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::firstOrNew(['email' => 'admin@festivalfood']);
        
        if (!$admin->exists) {
            $admin->name = 'Admin Festival';
            $admin->password = Hash::make('12345678');
            $admin->save();
        } else {
            // Update password jika admin sudah ada
            $admin->password = Hash::make('12345678');
            $admin->save();
        }
    }
}
