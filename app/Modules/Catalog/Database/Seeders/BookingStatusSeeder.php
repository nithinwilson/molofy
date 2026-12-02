<?php

namespace App\Modules\Catalog\Database\Seeders;

use App\Modules\Catalog\Models\BookingStatus;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

class BookingStatusSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $bookingStatuses = [
            'pending' => ['de' => 'Ausstehend', 'en' => 'Pending', 'it' => 'In attesa'],
            'confirmed' => ['de' => 'Bestätigt', 'en' => 'Confirmed', 'it' => 'Confermato'],
            'onboarded' => ['de' => 'An Bord', 'en' => 'Onboarded', 'it' => 'A bordo'],
            'cancelled' => ['de' => 'Storniert', 'en' => 'Cancelled', 'it' => 'Annullato'],
            'refunded' => ['de' => 'Erstattet', 'en' => 'Refunded', 'it' => 'Rimborsato'],
        ];

        foreach ($bookingStatuses as $slug => $names) {
            BookingStatus::updateOrCreate(
                ['slug' => $slug],
                ['name' => $this->tr($names), 'active' => true]
            );
        }
    }
}
