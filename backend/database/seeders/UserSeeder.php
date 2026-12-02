<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Un usuario de demostración por rol. La contraseña sale de SEED_PASSWORD
 * en el .env; si está vacía se usa una de ejemplo y se avisa en consola.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_PASSWORD') ?: 'IscDemo2026*';

        if (! env('SEED_PASSWORD')) {
            $this->command?->warn('SEED_PASSWORD vacío: se usó la contraseña de ejemplo IscDemo2026*');
        }

        $usuarios = [
            ['admin', 'Administrador del sitio (demo)', Role::ADMIN],
            ['jefe', 'Jefe de departamento (demo)', Role::JEFE],
            ['coordinador', 'Coordinador de carrera (demo)', Role::COORDINADOR],
            ['directiva', 'Directiva (demo)', Role::DIRECTIVA],
            ['docente', 'Docente (demo)', Role::DOCENTE],
            ['editor', 'Editor de contenido (demo)', Role::EDITOR],
        ];

        foreach ($usuarios as [$username, $nombre, $rol]) {
            User::updateOrCreate(['username' => $username], [
                'role_id' => Role::where('nombre', $rol)->value('id'),
                'name' => $nombre,
                'email' => "{$username}@isccholuteca.com",
                'password' => $password,
                'activo' => true,
            ]);
        }
    }
}
