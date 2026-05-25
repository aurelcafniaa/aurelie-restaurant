<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    public function run(): void
    {

        // LANTAI 1

        for($i = 1; $i <= 8; $i++)
        {
            Table::create([

                'nomor_meja' =>
                    'MJ' . str_pad($i, 3, '0', STR_PAD_LEFT),

                'lantai' => 'Lantai 1',

                'tipe' => 'Regular'

            ]);
        }

        for($i = 1; $i <= 4; $i++)
        {
            Table::create([

                'nomor_meja' =>
                    'VIP ROOM ' . $i,

                'lantai' => 'Lantai 1',

                'tipe' => 'VIP'

            ]);
        }

        // LANTAI 2

        for($i = 9; $i <= 16; $i++)
{
    Table::create([

        'nomor_meja' =>
            'MJ' . str_pad($i, 3, '0', STR_PAD_LEFT),

        'lantai' => 'Lantai 2',

        'tipe' => 'Regular'

    ]);
}

        for($i = 5; $i <= 8; $i++)
        {
            Table::create([

                'nomor_meja' =>
                    'VIP ROOM ' . $i,

                'lantai' => 'Lantai 2',

                'tipe' => 'VIP'

            ]);
        }

    }
}