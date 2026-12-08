<?php

namespace Database\Seeders;

use App\Modules\Core\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            'de' => [
                'subject' => 'Buchungsbestätigung {{ booking_reference }}',
                'body' => 'Ihre Bootsbuchung {{ booking_reference }} wurde bestätigt.',
            ],
            'en' => [
                'subject' => 'Booking confirmation {{ booking_reference }}',
                'body' => 'Your boat booking {{ booking_reference }} has been confirmed.',
            ],
            'it' => [
                'subject' => 'Conferma prenotazione {{ booking_reference }}',
                'body' => 'La prenotazione {{ booking_reference }} è stata confermata.',
            ],
        ];

        foreach ($templates as $locale => $template) {
            EmailTemplate::query()->updateOrCreate(
                [
                    'template_code' => 'boat_booking_confirmation',
                    'locale' => $locale,
                    'version' => 1,
                ],
                [
                    ...$template,
                    'is_active' => true,
                ],
            );
        }
    }
}
