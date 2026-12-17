<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpeditionSeeder extends Seeder
{
    public function run()
    {
        $names = [
            'AnterAja',
            'ID Express',
            'J&T Cargo',
            'J&T Express',
            'JNE',
            'JNE Trucking (JTR)',
            'Lion Parcel',
            'Ninja Xpress',
            'Paxel',
            'POS Indonesia',
            'SAP Express',
            'SiCepat Ekspres',
            'TIKI',
            'Wahana',
        ];

        foreach ($names as $name)
        {
            DB::table('expeditions')->updateOrInsert(
                ['name' => $name],
                [
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
