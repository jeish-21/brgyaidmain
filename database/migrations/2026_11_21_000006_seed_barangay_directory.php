<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const BARANGAYS = [
        'Alang-alang',
        'Alegria',
        'Anomar',
        'Aurora',
        'Balibayon',
        'Baybay',
        'Bilabid',
        'Bitaugan',
        'Bonifacio',
        'Buenavista',
        'Cabongbongan',
        'Cagniog',
        'Cagutsan',
        'Canlanipa',
        'Cantiasay',
        'Capalayan',
        'Catadman',
        'Danao',
        'Danawan',
        'Day-asan',
        'Ipil',
        'Libuac',
        'Lipata',
        'Lisondra',
        'Luna',
        'Mabini',
        'Mabua',
        'Manjagao',
        'Mapawa',
        'Mat-i',
        'Nabago',
        'Nonoc',
        'Orok',
        'Poctoy',
        'Punta Bilar',
        'Quezon',
        'Rizal',
        'Sabang',
        'San Isidro',
        'San Jose',
        'San Juan',
        'San Pedro (Hanigad)',
        'San Roque',
        'Serna (Bad-asay)',
        'Sidlakan',
        'Silop',
        'Sugbay',
        'Sukailang',
        'Taft (Poblacion)',
        'Talisay',
        'Togbongon',
        'Trinidad',
        'Washington (Poblacion)',
        'Zaragoza',
    ];

    public function up(): void
    {
        Schema::table('barangays', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
        });

        DB::table('barangays')
            ->whereNotIn('name', self::BARANGAYS)
            ->update(['is_active' => false]);

        $now = now();
        DB::table('barangays')->insertOrIgnore(array_map(
            fn (string $name): array => [
                'name' => $name,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            self::BARANGAYS
        ));
    }

    public function down(): void
    {
        Schema::table('barangays', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
