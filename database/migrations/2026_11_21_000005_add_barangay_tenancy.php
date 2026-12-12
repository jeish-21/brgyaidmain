<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('applications', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('scholarships', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('budget_transactions', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('interviews', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('announcements', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('staff_access_requests', function (Blueprint $table) {
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropUnique('app_settings_key_unique');
            $table->foreignId('barangay_id')->nullable()->constrained()->nullOnDelete();
            $table->unique(['key', 'barangay_id']);
        });

        $legacyProfileName = DB::table('app_settings')
            ->where('key', 'barangay_name')
            ->whereNull('barangay_id')
            ->value('value');
        if (is_string($legacyProfileName) && trim($legacyProfileName) !== '') {
            $this->ensureBarangay(trim($legacyProfileName));
        }

        foreach (DB::table('applications')->whereNotNull('barangay')->distinct()->pluck('barangay') as $label) {
            if (is_string($label) && trim($label) !== '') {
                $this->ensureBarangay(trim($label));
            }
        }

        $barangays = DB::table('barangays')->get(['id', 'name']);
        foreach ($barangays as $barangay) {
            DB::table('applications')
                ->whereRaw('LOWER(TRIM(barangay)) = ?', [mb_strtolower($barangay->name)])
                ->update(['barangay_id' => $barangay->id]);
        }

        $studentUsers = DB::table('users')
            ->where('role', 'student')
            ->whereNull('barangay_id')
            ->pluck('id');
        foreach ($studentUsers as $userId) {
            $barangayIds = DB::table('applications')
                ->where('user_id', $userId)
                ->whereNotNull('barangay_id')
                ->distinct()
                ->pluck('barangay_id');
            if ($barangayIds->count() === 1) {
                DB::table('users')->where('id', $userId)->update(['barangay_id' => $barangayIds->first()]);
            }
        }

        foreach (DB::table('scholarships')->whereNull('barangay_id')->pluck('id') as $scholarshipId) {
            $barangayIds = DB::table('applications')
                ->where('scholarship_id', $scholarshipId)
                ->whereNotNull('barangay_id')
                ->distinct()
                ->pluck('barangay_id');
            if ($barangayIds->count() === 1) {
                DB::table('scholarships')->where('id', $scholarshipId)->update(['barangay_id' => $barangayIds->first()]);
            }
        }

        $this->assignFromApplication('budget_transactions');
        $this->assignFromApplication('interviews');
        $this->assignFromCreator('interviews');
        $this->assignFromCreator('announcements');
        $this->assignFromCreator('audit_logs', 'actor_id');
        $this->assignFromCreator('budget_transactions');

        foreach (DB::table('staff_access_requests')->whereNull('barangay_id')->get(['id', 'user_id']) as $request) {
            $barangayId = DB::table('users')->where('id', $request->user_id)->value('barangay_id');
            if ($barangayId) {
                DB::table('staff_access_requests')->where('id', $request->id)->update(['barangay_id' => $barangayId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropUnique('app_settings_key_barangay_id_unique');
            $table->dropConstrainedForeignId('barangay_id');
            $table->unique('key');
        });

        foreach (['staff_access_requests', 'audit_logs', 'announcements', 'interviews', 'budget_transactions', 'scholarships', 'applications', 'users'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('barangay_id');
            });
        }
    }

    private function ensureBarangay(string $name): void
    {
        $exists = DB::table('barangays')
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->exists();
        if (! $exists) {
            DB::table('barangays')->insert([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function assignFromApplication(string $table): void
    {
        foreach (DB::table($table)->whereNull('barangay_id')->get(['id', 'application_id']) as $record) {
            if (! $record->application_id) {
                continue;
            }
            $barangayId = DB::table('applications')->where('id', $record->application_id)->value('barangay_id');
            if ($barangayId) {
                DB::table($table)->where('id', $record->id)->update(['barangay_id' => $barangayId]);
            }
        }
    }

    private function assignFromCreator(string $table, string $creatorColumn = 'created_by'): void
    {
        foreach (DB::table($table)->whereNull('barangay_id')->get(['id', $creatorColumn]) as $record) {
            if (! $record->{$creatorColumn}) {
                continue;
            }
            $barangayId = DB::table('users')->where('id', $record->{$creatorColumn})->value('barangay_id');
            if ($barangayId) {
                DB::table($table)->where('id', $record->id)->update(['barangay_id' => $barangayId]);
            }
        }
    }
};
