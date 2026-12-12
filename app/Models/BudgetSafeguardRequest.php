<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetSafeguardRequest extends Model
{
    use BelongsToBarangay;

    protected $fillable = [
        'barangay_id',
        'request_type',
        'fiscal_year',
        'program',
        'related_program',
        'application_id',
        'amount',
        'reason',
        'status',
        'resolved_at',
        'resolved_by',
        'resolution_note',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'resolved_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
