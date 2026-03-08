<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pegawai::factory(25)->create();

        // $faker = Faker::create('id_ID');
        
        // for ($i=0; $i < 25; $i++) {
        //     Pegawai::create([
        //         'nama_pegawai' => $faker->name(),
        //         'nik' => $faker->randomNumber(9),
        //         'alamat' => $faker->address(),
        //         'umur' => $faker->numberBetween(18,60),
        //         'tanggal_lahir' => $faker->date(),
        //         'tempat_lahir' => $faker->city(),
        //         'jenis_kelamin' => $faker->randomElement(['laki-laki','perempuan']),
        //     ]);

        // Pegawai::created([
        //     'nama_pegawai'      => 'Siapa Namanya',
        //     'nik'               => '098761263',
        //     'alamat'            => 'Jl Bulan 01',
        //     'umur'              => 25,
        //     'tanggal_lahir'     => '2025-01-01',
        //     'tempat_lahir'      => 'Bandung',
        //     'jenis_kelamin'     => 'laki-laki',
        // ]);
        // }
    }
}
