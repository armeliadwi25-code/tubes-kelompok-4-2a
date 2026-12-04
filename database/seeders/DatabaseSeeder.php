<?php

namespace Database\Seeders;

use App\Models\Fisher;
use App\Models\PriceReference;
use App\Models\Product;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $regions = collect([
            ['Lamongan', -7.1167, 112.4167],
            ['Tuban', -6.8976, 112.0647],
            ['Probolinggo', -7.7543, 113.2159],
            ['Banyuwangi', -8.2192, 114.3691],
            ['Surabaya', -7.2575, 112.7521],
            ['Situbondo', -7.7062, 114.0094],
        ])->map(fn($r) => Region::create([
            'name' => $r[0],
            'latitude' => $r[1],
            'longitude' => $r[2],
        ]));

        $slamet = User::create([
            'name' => 'Pak Slamet',
            'email' => 'slamet@test.com',
            'password' => Hash::make('password'),
            'role' => 'nelayan',
        ]);
        $f1 = Fisher::create([
            'user_id' => $slamet->id,
            'region_id' => $regions[0]->id,
            'boat_name' => 'KM Rezeki Laut',
            'tpi_name' => 'TPI Brondong',
            'phone' => '081200000001',
        ]);

        $rohim = User::create([
            'name' => 'Pak Rohim',
            'email' => 'rohim@test.com',
            'password' => Hash::make('password'),
            'role' => 'nelayan',
        ]);
        $f2 = Fisher::create([
            'user_id' => $rohim->id,
            'region_id' => $regions[1]->id,
            'boat_name' => 'KM Samudra',
            'tpi_name' => 'TPI Palang',
            'phone' => '081200000002',
        ]);

        foreach ([['Ikan Tongkol', 32000, 120], ['Ikan Tenggiri', 78000, 20], ['Cumi-cumi', 65000, 40]] as $p) {
            Product::create([
                'fisher_id' => $f1->id,
                'name' => $p[0],
                'price_per_kg' => $p[1],
                'stock_kg' => $p[2],
                'catch_date' => now()->subDay(),
            ]);
        }

        foreach ([['Ikan Kembung', 28000, 85], ['Ikan Layur', 36000, 55]] as $p) {
            Product::create([
                'fisher_id' => $f2->id,
                'name' => $p[0],
                'price_per_kg' => $p[1],
                'stock_kg' => $p[2],
                'catch_date' => now()->subDays(2),
            ]);
        }

        // Harga tengkulak (lebih rendah dari harga langsung)
        foreach ([
            [0, 'Ikan Tongkol', 24000],
            [0, 'Ikan Tenggiri', 60000],
            [0, 'Cumi-cumi', 50000],
            [1, 'Ikan Kembung', 21000],
            [1, 'Ikan Layur', 27000],
        ] as $r) {
            PriceReference::create([
                'region_id' => $regions[$r[0]]->id,
                'fish_name' => $r[1],
                'middleman_price' => $r[2],
            ]);
        }
    }
}