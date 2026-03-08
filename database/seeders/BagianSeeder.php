<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bagian;

class BagianSeeder extends Seeder
{
    
    public function run(): void
    {
        $bagian = ['produksi', 'keuangan', 'pengadaan', 'umum', 'k3', 'teknik', 'kantor' ];

        foreach ($bagian as $item) {
            Bagian::create([
                'nama_bagian' => $item
            ]);
        }
    }
}
