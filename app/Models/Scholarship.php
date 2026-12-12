<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBarangay;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use BelongsToBarangay;

    protected $fillable = [
        'barangay_id',
        'name',
        'scholarship_type',
        'description',
        'amount',
        'eligibility',
        'deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'deadline' => 'date',
        ];
    }
}
