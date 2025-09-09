<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::firstOrCreate(
            ['name' => 'Remaja Masjid Al-Ikhlas'],
            [
                'vision' => 'Menjadi wadah pembinaan remaja masjid yang berkhidmat untuk umat.',
                'mission' => "1) Meningkatkan keimanan dan ketakwaan.\n2) Menguatkan literasi keislaman dan keterampilan sosial.\n3) Menggerakkan program dakwah, sosial, dan pemberdayaan.",
                'about' => 'Profil singkat organisasi remaja masjid.',
                'social_links' => ['instagram' => null, 'facebook' => null],
            ]
        );
    }
}
