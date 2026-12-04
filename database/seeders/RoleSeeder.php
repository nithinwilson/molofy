<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\Role;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed the default roles and their translated labels.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'provider',
                'label' => ['de' => 'Anbieter', 'en' => 'Provider', 'it' => 'Fornitore'],
            ],
            [
                'name' => 'operator',
                'label' => ['de' => 'Betreiber', 'en' => 'Operator', 'it' => 'Operatore'],
            ],
            [
                'name' => 'skipper',
                'label' => ['de' => 'Skipper', 'en' => 'Skipper', 'it' => 'Skipper'],
            ],
            [
                'name' => 'crew_member',
                'label' => ['de' => 'Besatzungsmitglied', 'en' => 'Crew Member', 'it' => 'Membro dell\'equipaggio'],
            ],
        ];

        foreach ($roles as $role) {
            $existing = Role::query()
                ->where('name', $role['name'])
                ->where('guard_name', 'web')
                ->first();

            if ($existing === null) {
                Role::create([
                    'name' => $role['name'],
                    'guard_name' => 'web',
                    'label' => $this->tr($role['label']),
                ]);

                continue;
            }

            if (blank($existing->getAttributes()['label'] ?? null)) {
                $existing->label = $this->tr($role['label']);
                $existing->save();
            }
        }
    }
}
