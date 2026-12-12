<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToBarangay
{
    protected static function bootBelongsToBarangay(): void
    {
        static::addGlobalScope('barangay', function (Builder $builder): void {
            $user = auth()->user();
            if ($user?->role !== 'admin') {
                return;
            }

            if (! $user->barangay_id) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where(
                $builder->getModel()->qualifyColumn('barangay_id'),
                $user->barangay_id
            );
        });

        static::saving(function (Model $model): void {
            $user = auth()->user();
            if ($user?->role === 'admin') {
                $model->setAttribute('barangay_id', $user->barangay_id);
            }
        });
    }
}
