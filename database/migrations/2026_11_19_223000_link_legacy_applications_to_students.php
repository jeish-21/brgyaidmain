<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $matches = DB::table('applications')
            ->join('users', function ($join) {
                $join->on(DB::raw('LOWER(TRIM(users.email))'), '=', DB::raw('LOWER(TRIM(applications.email))'));
            })
            ->whereNull('applications.user_id')
            ->whereNotNull('applications.email')
            ->where('users.role', 'student')
            ->whereRaw('LOWER(TRIM(users.name)) = LOWER(TRIM(applications.full_name))')
            ->select('applications.id', 'users.id as user_id')
            ->get();

        foreach ($matches as $match) {
            DB::table('applications')
                ->where('id', $match->id)
                ->whereNull('user_id')
                ->update(['user_id' => $match->user_id]);
        }
    }

    public function down(): void
    {
    }
};
