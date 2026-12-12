<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetTransaction extends Model
{
    use BelongsToBarangay;

    public const TYPES = ['allotment', 'disbursement'];

    protected $fillable = [
        'reference',
        'barangay_id',
        'type',
        'program',
        'amount',
        'fiscal_year',
        'transaction_date',
        'beneficiary',
        'application_id',
        'description',
        'status',
        'created_by',
        'supporting_document_path',
        'audit_flagged_at',
        'audit_flag_note',
        'schedule_locked_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
            'audit_flagged_at' => 'datetime',
            'schedule_locked_at' => 'datetime',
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
}
