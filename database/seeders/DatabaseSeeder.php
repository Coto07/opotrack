<?php

namespace Database\Seeders;

use App\Models\Rol;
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
        // 1.Roles
        $this->call([RolSeeder::class, PruebaFisicaSeeder::class, PreguntaSeeder::class]);
        $this->call([RolSeeder::class, PruebaFisicaSeeder::class, PreguntaSeeder::class, DemoSeeder::class]);

    // 2. Usuario administrador inicial
        $admin = User::firstOrNew(['email' => 'admin@opotrack.test']);
        $admin->name = 'Administrador';
        $admin->password = 'admin1234';
        $admin->rol_id = Rol::where('nombre', 'admin')->value('id');
        $admin->save();
    }
}
