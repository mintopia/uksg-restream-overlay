<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::whereEmail('uksgmarathon@gmail.com')->first();
        if (!$user) {
            $user = new User();
            $user->email = 'uksgmarathon@gmail.com';
        }
        $user->name = 'UKSG Marathon';
        $user->password = 'Password123!';
        $user->save();

        $items = [
            'host' => 'Host',
            'comm1' => 'Commentator 1',
            'comm2' => 'Commentator 2',
        ];
        foreach ($items as $code => $title) {
            $item = Item::whereCode($code)->first();
            if (!$item) {
                $item = new Item();
                $item->code = $code;
            }
            $item->title = $title;
            $item->save();
        }
    }
}
