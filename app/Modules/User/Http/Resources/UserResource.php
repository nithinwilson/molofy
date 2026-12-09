<?php

namespace App\Modules\User\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Presents a user for the admin Inertia pages.
 */
class UserResource extends JsonResource
{
    /**
     * Map the user to its frontend array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'is_active' => (bool) $this->is_active,
            'roles' => $this->roles->pluck('name')->all(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
