<?php

namespace App\Modules\Core\Concerns;

use Illuminate\Validation\Rules\Password;

/**
 * Trait containing password validation rules used by Fortify actions.
 */
trait PasswordValidationRules
{
    /**
     * Get the validation rules for passwords.
     *
     * @return list<Password|string>
     */
    protected function passwordRules(): array
    {
        return ['required', 'string', 'confirmed', Password::defaults()];
    }
}
