<?php

namespace App\Modules\Setting\Http\Controllers;

use App\Modules\Auth\Models\User;
use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\Setting\Http\Requests\UpdateBoatCancellationSettingRequest;
use App\Modules\Setting\Services\BoatCancellationSettingService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BoatCancellationSettingController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  BoatCancellationSettingService  $cancellationSettingService  Service handling cancellation setting persistence.
     */
    public function __construct(
        private readonly BoatCancellationSettingService $cancellationSettingService,
    ) {}

    /**
     * Show the cancellation settings page.
     *
     * @return Response Inertia response with the active setting.
     */
    public function edit(): Response
    {
        $setting = $this->cancellationSettingService->current();

        return Inertia::render('cancellation-settings/Index', [
            'setting' => $setting === null ? null : [
                'free_cancellation_hours' => $setting->free_cancellation_hours,
                'updated_by_name' => $setting->updatedBy?->name,
                'updated_at' => $setting->updated_at?->toIso8601String(),
            ],
        ]);
    }

    /**
     * Save the free cancellation period and go back to the page with a success toast.
     *
     * @param  UpdateBoatCancellationSettingRequest  $request  Validated cancellation setting request.
     * @return RedirectResponse Redirect to the cancellation settings page.
     */
    public function update(UpdateBoatCancellationSettingRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->cancellationSettingService->save((int) $request->validated('free_cancellation_hours'), $user);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Cancellation settings saved.')]);

        return to_route('cancellation-settings.edit');
    }
}
