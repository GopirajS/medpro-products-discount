<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        $user =new User();
        $user->name ='Admin User';
        $user->email ='admin@gmail.com';
        $user->role = 0;
        $user->phone = '8778582299';
        $user->password =Hash::make('demo');
        $user->save();


        $user =new User();
        $user->name ='Client ';
        $user->email ='client@gmail.com';
        $user->role = 0;
        $user->phone = '1212121212';
        $user->password =Hash::make('demo');
        $user->save();
        
       
    }
}
