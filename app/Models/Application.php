<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use BelongsToBarangay;

    public const GWA_SCALES = [
        'percentage' => 'Percentage (higher is better)',
        'point_lower_better' => 'Point scale (lower is better)',
        'unclassified' => 'Scale not recorded (manual review)',
    ];

    public const STUDENT_GWA_SCALES = [
        'percentage' => 'Percentage (higher is better)',
        'point_lower_better' => 'Point scale (lower is better)',
    ];

    public const VALID_ID_TYPES = [
        'student_id' => 'School ID',
        'national_id' => 'National ID',
        'passport' => 'Passport',
        'drivers_license' => "Driver's License",
        'voters_id' => "Voter's ID",
        'umid' => 'SSS / GSIS UMID Card',
        'postal_id' => 'Postal ID',
        'other' => 'Other government-issued ID',
    ];

    public const STATUSES = [
        'Document Review',
        'Pending Review',
        'Under Review',
        'Incomplete Docs',
        'Verified',
        'Shortlisted',
        'Approved',
        'Rejected',
    ];

    public const DOCUMENT_DEFICIENCIES = [
        'missing' => 'Missing document',
        'unreadable' => 'Blurry or unreadable document',
        'incorrect' => 'Incorrect document type',
        'expired' => 'Expired document',
        'other' => 'Other issue',
    ];

    protected $fillable = [
        'user_id',
        'barangay_id',
        'scholarship_id',
        'full_name',
        'barangay',
        'contact_number',
        'email',
        'monthly_income',
        'scholarship_type',
        'school',
        'course',
        'gwa',
        'gwa_scale',
        'academic_year',
        'year_level',
        'documents',
        'status',
        'valid_id_path',
        'valid_id_type',
        'valid_id_number',
        'valid_id_expiration_date',
        'valid_id_saved_at',
        'valid_id_submitted_at',
        'document_deficiency',
        'document_review_notes',
        'document_reviewed_at',
        'document_reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'documents' => 'array',
            'monthly_income' => 'decimal:2',
            'valid_id_number' => 'encrypted',
            'valid_id_expiration_date' => 'date',
            'valid_id_saved_at' => 'datetime',
            'valid_id_submitted_at' => 'datetime',
            'document_reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function jurisdiction(): BelongsTo
    {
        return $this->belongsTo(Barangay::class, 'barangay_id');
    }

    public function documentReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'document_reviewed_by');
    }
}
