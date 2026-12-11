<?php

namespace App\Modules\Setting\Http\Requests;

use App\Modules\Boat\Models\Boat;
use App\Modules\Experience\Models\BoatExperience;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateBoatDepositSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool Always true; access is limited by route middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for the deposit setting update.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'target' => ['required', 'string'],
            'rule_type' => ['required', Rule::in(['percentage', 'fixed_per_seat'])],
            'value' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Add extra validation: target must exist and percentage may not exceed 100.
     *
     * @param  Validator  $validator  The validator instance to attach the after hook to.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $target = (string) $this->input('target');
            $parsed = $this->parseTarget($target);

            if ($parsed === null) {
                $validator->errors()->add('target', __('Invalid boat or experience selection.'));

                return;
            }

            if ($parsed['scope_type'] === 'boat' && ! Boat::query()->whereKey($parsed['boat_id'])->exists()) {
                $validator->errors()->add('target', __('Invalid boat or experience selection.'));

                return;
            }

            if ($parsed['scope_type'] === 'experience' && ! BoatExperience::query()->whereKey($parsed['experience_id'])->exists()) {
                $validator->errors()->add('target', __('Invalid boat or experience selection.'));

                return;
            }

            if ($this->input('rule_type') === 'percentage' && (float) $this->input('value') > 100) {
                $validator->errors()->add('value', __('The deposit percentage may not be greater than 100.'));
            }
        });
    }

    /**
     * Build the validated deposit payload (scope, rule type and amounts) for the service.
     *
     * @return array{
     *     scope_type: string,
     *     boat_id: int|null,
     *     experience_id: int|null,
     *     rule_type: string,
     *     percentage: float|null,
     *     fixed_amount: float|null
     * }
     */
    public function depositData(): array
    {
        $parsed = $this->parseTarget((string) $this->validated('target'));

        if ($parsed === null) {
            throw new \InvalidArgumentException('Invalid deposit settings target.');
        }

        $ruleType = (string) $this->validated('rule_type');
        $value = (float) $this->validated('value');

        return [
            'scope_type' => $parsed['scope_type'],
            'boat_id' => $parsed['boat_id'],
            'experience_id' => $parsed['experience_id'],
            'rule_type' => $ruleType,
            'percentage' => $ruleType === 'percentage' ? $value : null,
            'fixed_amount' => $ruleType === 'fixed_per_seat' ? $value : null,
        ];
    }

    /**
     * Convert a target key into scope and ids.
     *
     * A target is what the rule applies to: "global" (all boats), "boat-{id}" or "experience-{id}".
     *
     * @param  string  $target  Target key submitted by the form.
     * @return array{scope_type: string, boat_id: int|null, experience_id: int|null}|null
     */
    public function parseTarget(string $target): ?array
    {
        if ($target === 'global') {
            return [
                'scope_type' => 'global',
                'boat_id' => null,
                'experience_id' => null,
            ];
        }

        if (preg_match('/^boat[-:](\d+)$/', $target, $matches) === 1) {
            return [
                'scope_type' => 'boat',
                'boat_id' => (int) $matches[1],
                'experience_id' => null,
            ];
        }

        if (preg_match('/^experience[-:](\d+)$/', $target, $matches) === 1) {
            return [
                'scope_type' => 'experience',
                'boat_id' => null,
                'experience_id' => (int) $matches[1],
            ];
        }

        return null;
    }
}
