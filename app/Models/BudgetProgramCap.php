<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetProgramCap extends Model
{
    use BelongsToBarangay;

    protected $fillable = [
        'barangay_id',
        'program',
        'fiscal_year',
        'cap_amount',
        'reason',
        'set_by',
    ];

    protected function casts(): array
    {
        return [
            'cap_amount' => 'decimal:2',
        ];
    }

    public function setter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'set_by');
    }
}
