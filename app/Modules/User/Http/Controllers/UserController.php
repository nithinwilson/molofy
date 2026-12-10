<?php

namespace App\Modules\User\Http\Controllers;

use App\Modules\Auth\Models\User;
use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\User\Http\Requests\UserValidationRequest;
use App\Modules\User\Http\Resources\UserResource;
use App\Modules\User\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(private readonly UserService $userService) {}

    /**
     * Display the paginated users list.
     */
    public function index(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('users/Index', [
            'users' => Inertia::defer(fn () => $this->userService->paginate($filters)),
            'filters' => $filters,
        ]);
    }

    /**
     * Filter the users list via POST.
     */
    public function filter(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('users/Index', [
            'users' => $this->userService->paginate($filters),
            'filters' => $filters,
        ]);
    }

    /**
     * Build list filters from the request.
     *
     * @return array{search: string, status: string, sort_by: string, sort_order: string, per_page: int}
     */
    private function filters(Request $request): array
    {
        return [
            'search' => $request->string('search')->trim()->toString(),
            'status' => $request->string('status')->toString(),
            'sort_by' => $request->string('sort_by', 'created_at')->toString(),
            'sort_order' => $request->string('sort_order', 'desc')->toString(),
            'per_page' => $request->integer('per_page', 10),
        ];
    }

    /**
     * Show the create user form.
     */
    public function create(): Response
    {
        return Inertia::render('users/Create');
    }

    /**
     * Store a new user and send a password reset email.
     */
    public function store(UserValidationRequest $request): RedirectResponse
    {
        $this->userService->create($request->validated());

        return $this->redirectWithToast('users.index', __('User created successfully. A password reset email has been sent.'));
    }

    /**
     * Show the edit user form.
     */
    public function edit(User $user): Response
    {
        return Inertia::render('users/Edit', [
            'user' => UserResource::make($user->load('roles:id,name'))->resolve(),
        ]);
    }

    /**
     * Update the given user.
     */
    public function update(UserValidationRequest $request, User $user): RedirectResponse
    {
        $this->userService->update($user, $request->validated());

        return $this->redirectWithToast('users.index', __('User updated successfully.'));
    }

    /**
     * Delete the given user (never the authenticated one).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);

        $this->userService->delete($user);

        return $this->redirectWithToast('users.index', __('User deleted successfully.'));
    }
}
