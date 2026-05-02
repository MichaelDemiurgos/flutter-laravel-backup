<?php

namespace Database\Seeders;

use App\Models\Field;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            [
                'name' => 'Lapangan Futsal International',
                'foto_lapangan' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=800',
                'type' => 'Futsal',
                'location_type' => 'Indoor',
                'price' => 150000,
                'capacity' => 10,
                'status' => 'available',
                'description' => 'Lapangan futsal dengan standar internasional dan rumput sintetis berkualitas tinggi.',
            ],
            [
                'name' => 'Lapangan Futsal Standard',
                'foto_lapangan' => 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?q=80&w=800',
                'type' => 'Futsal',
                'location_type' => 'Indoor',
                'price' => 100000,
                'capacity' => 10,
                'status' => 'available',
                'description' => 'Lapangan futsal standar dengan fasilitas lengkap.',
            ],
            [
                'name' => 'Lapangan Badminton Pro 1',
                'foto_lapangan' => 'https://images.unsplash.com/photo-1626225967045-9410dd99605d?q=80&w=800',
                'type' => 'Badminton',
                'location_type' => 'Indoor',
                'price' => 50000,
                'capacity' => 4,
                'status' => 'available',
                'description' => 'Lapangan badminton dengan lantai kayu parket premium.',
            ],
            [
                'name' => 'Lapangan Badminton Pro 2',
                'foto_lapangan' => 'https://images.unsplash.com/photo-1521537634581-0dced2fee2ef?q=80&w=800',
                'type' => 'Badminton',
                'location_type' => 'Indoor',
                'price' => 50000,
                'capacity' => 4,
                'status' => 'available',
                'description' => 'Lapangan badminton dengan lantai vinyl standar BWF.',
            ],
            [
                'name' => 'Arena Basket Elite',
                'foto_lapangan' => 'https://images.unsplash.com/photo-1504450758481-7338eba7524a?q=80&w=800',
                'type' => 'Basket',
                'location_type' => 'Indoor',
                'price' => 200000,
                'capacity' => 12,
                'status' => 'available',
                'description' => 'Lapangan basket indoor dengan ring standar NBA dan tribun penonton.',
            ],
        ];

        foreach ($fields as $field) {
            Field::create($field);
        }
    }
}
