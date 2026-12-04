<?php

namespace App\Modules\Experience\Models;

use App\Modules\Core\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Season extends Model
{
    use HasTranslations;
    use LogsModelActivity;

    public $timestamps = false;

    protected $guarded = [];

    public array $translatable = ['name'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'active' => 'boolean',
        ];
    }

    /**
     * Active seasons ordered so the highest priority comes first.
     */
    public function scopeActiveByPriority(Builder $query): Builder
    {
        return $query->where('active', true)->orderByDesc('priority');
    }

    /**
     * Pick the season that applies to a date from seasons ordered by priority.
     *
     * @param  Collection<int, Season>  $seasons
     * @param  string  $date  Date in Y-m-d format.
     */
    public static function resolve(Collection $seasons, string $date): ?self
    {
        return $seasons->first(
            fn (self $season): bool => $season->start_date->toDateString() <= $date
                && $season->end_date->toDateString() >= $date
        );
    }
}
