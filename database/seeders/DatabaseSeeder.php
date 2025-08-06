<?php

namespace Database\Seeders;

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
            $this->call([
            KumdagSeeder::class,
            SekretariatSeeder::class,
            AlamandaSeeder::class,
            NusantaraSeeder::class,
            PertanianSeeder::class,
            VictorySeeder::class,
            PandawaSeeder::class,
            NasionalSeeder::class,
        ]);
    }
}
