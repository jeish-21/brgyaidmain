<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $applicationIds = DB::table('applications')
            ->join('users', 'users.id', '=', 'applications.user_id')
            ->whereNotNull('applications.email')
            ->whereRaw('LOWER(TRIM(applications.email)) = LOWER(TRIM(users.email))')
            ->whereRaw('LOWER(TRIM(applications.full_name)) <> LOWER(TRIM(users.name))')
            ->pluck('applications.id');

        DB::table('applications')
            ->whereIn('id', $applicationIds)
            ->update(['user_id' => null]);
    }

    public function down(): void
    {
    }
};
