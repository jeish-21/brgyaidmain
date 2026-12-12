<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipRenewal extends Model
{
    use BelongsToBarangay;

    public const STATUSES = [
        'eligible' => 'Eligible',
        'grades_submitted' => 'Grades submitted',
        'renewed' => 'Renewed',
        'not_renewed' => 'Not renewed',
    ];

    protected $fillable = [
        'barangay_id',
        'application_id',
        'recorded_by',
        'applicant_name',
        'beneficiary_type',
        'school',
        'course',
        'academic_year',
        'status',
        'renewal_gwa',
        'grades_document_path',
        'grades_submitted_at',
        'decision_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'grades_submitted_at' => 'datetime',
            'decision_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
