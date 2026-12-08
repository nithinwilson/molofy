<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class PlatformAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = $this->configuredString('email');
        $password = $this->configuredString('password');
        $name = $this->configuredString('name');

        if (app()->isLocal()) {
            $email ??= 'developer@example.com';
            $password ??= 'password';
            $name ??= 'Molofy Developer';
        }

        if ($email === null || $password === null || $name === null) {
            throw new RuntimeException(
                'MOLOFY_ADMIN_EMAIL, MOLOFY_ADMIN_PASSWORD and MOLOFY_ADMIN_NAME are required outside local environments.',
            );
        }

        [$firstName, $lastName] = $this->splitName($name);

        $admin = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_platform_admin' => true,
                'preferred_language' => 'de',
                'is_active' => true,
            ],
        );

        $admin->syncRoles(['platform_admin']);
    }

    /**
     * @return array{string, string}
     */
    private function splitName(string $name): array
    {
        $parts = preg_split('/\s+/', trim($name), 2);

        if ($parts === false) {
            return [$name, ''];
        }

        return [$parts[0], $parts[1] ?? ''];
    }

    private function configuredString(string $key): ?string
    {
        $value = config("molofy.platform_admin.{$key}");

        return is_string($value) && $value !== '' ? $value : null;
    }
}
