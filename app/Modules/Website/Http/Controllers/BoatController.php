<?php

namespace App\Modules\Website\Http\Controllers;

use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class BoatController extends Controller
{
    /**
     * Show the list of boat experiences.
     */
    public function index(): Response
    {
        return Inertia::render('website/boats/Index', [
            'experiences' => $this->experiences(),
        ]);
    }

    /**
     * Show a single boat experience.
     */
    public function show(int $id): Response
    {
        $experience = collect($this->experiences())->firstWhere('id', $id);

        abort_if($experience === null, 404);

        return Inertia::render('website/boats/Show', [
            'experience' => $experience,
        ]);
    }

    /**
     * Return the static experiences. Replace with a database query later and keep the same array shape.
     *
     * @return list<array{id: int, title: string, short_description: string, description: string, duration_minutes: int, price_from: string|null}>
     */
    private function experiences(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Sunset cruise',
                'short_description' => 'A relaxed evening trip at sunset.',
                'description' => 'A three-hour trip that departs and returns to the same pier.',
                'duration_minutes' => 180,
                'price_from' => '60.00',
            ],
            [
                'id' => 2,
                'title' => 'Morning sail',
                'short_description' => 'A calm sailing trip in the morning.',
                'description' => 'A four-hour sailing trip that departs and returns to the same pier.',
                'duration_minutes' => 240,
                'price_from' => '70.00',
            ],
            [
                'id' => 3,
                'title' => 'Island hop',
                'short_description' => 'A full-day trip between the islands.',
                'description' => 'A six-hour trip with several stops around the archipelago.',
                'duration_minutes' => 360,
                'price_from' => '90.00',
            ],
        ];
    }
}
