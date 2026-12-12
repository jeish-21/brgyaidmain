<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportExport extends Model
{
    use BelongsToBarangay;

    protected $fillable = [
        'barangay_id',
        'generated_by',
        'format',
        'file_name',
        'file_path',
        'filters',
        'sections',
        'sha256',
        'file_size',
    ];

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'sections' => 'array',
            'file_size' => 'integer',
        ];
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
