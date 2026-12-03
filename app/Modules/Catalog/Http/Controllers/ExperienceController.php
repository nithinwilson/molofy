<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Models\Experience;
use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ExperienceController extends Controller
{
    /**
     * Display a listing of experiences.
     */
    public function index(): Response
    {
        return Inertia::render('Catalog/Experiences/Index', [
            'experiences' => Experience::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Experience $experience): array => [
                    'id' => $experience->id,
                    'name' => $experience->name,
                ]),
        ]);
    }
}
