<?php

use App\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        User::truncate();
        $user = new User;

        $user->name = 'Adminstrador';
        $user->email = 'admin@mail.com';
        $user->email_verified_at = Carbon::now();
        $user->password = bcrypt('admin');
        $user->remember_token = Str::random(10);
        $user->save();
    }
}
