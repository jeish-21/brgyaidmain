<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class AcademicYear implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)
            || preg_match('/^(\d{4})-(\d{4})$/', $value, $matches) !== 1
            || (int) $matches[2] !== (int) $matches[1] + 1) {
            $fail('Enter a valid academic year, such as 2026-2027.');
        }
    }
}
