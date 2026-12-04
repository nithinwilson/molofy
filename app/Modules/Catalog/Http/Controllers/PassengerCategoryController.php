<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Models\PassengerCategory;
use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class PassengerCategoryController extends Controller
{
    /**
     * Display a listing of passenger categories.
     */
    public function index(): Response
    {
        return Inertia::render('Catalog/PassengerCategories/Index', [
            'passengerCategories' => PassengerCategory::query()
                ->orderBy('id')
                ->get()
                ->map(fn (PassengerCategory $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'from_age' => $category->from_age,
                    'to_age' => $category->to_age,
                ]),
        ]);
    }
}
