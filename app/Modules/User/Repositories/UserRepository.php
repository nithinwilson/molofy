<?php

namespace App\Modules\User\Repositories;

use App\Modules\Auth\Models\User;
use App\Repositories\CommonFilterRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Data access for users.
 */
class UserRepository
{
    /**
     * Create a new user repository instance.
     */
    public function __construct(private readonly CommonFilterRepository $commonFilter) {}

    /**
     * Paginate users with search, status, and sort filters.
     *
     * @param  array{search?: string, status?: string, sort_by?: string, sort_order?: string, per_page?: int}  $filters
     * @return LengthAwarePaginator<int, User>
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = User::with('roles:id,name');

        $this->commonFilter->searchToMultipleFields($query, ['first_name', 'last_name', 'email'], $filters['search'] ?? '');

        $this->commonFilter->filterWithDirectFields($query, 'is_active', $filters['status'] ?? '');

        return $query
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_order'] ?? 'desc')
            ->orderBy('id', $filters['sort_order'] ?? 'desc')
            ->paginate(max(5, min(50, (int) ($filters['per_page'] ?? 10))))
            ->withQueryString();
    }

    /**
     * Persist a new user.
     */
    public function create(array $attributes): User
    {
        return User::create($attributes);
    }

    /**
     * Persist changes on the given user.
     */
    public function update(User $user, array $attributes): User
    {
        $user->forceFill($attributes)->save();

        return $user;
    }

    /**
     * Delete the given user.
     */
    public function delete(User $user): void
    {
        $user->delete();
    }
}
