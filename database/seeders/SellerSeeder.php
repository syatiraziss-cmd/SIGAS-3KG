<?php
namespace Database\Seeders;
use App\Models\{Seller, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SellerSeeder extends Seeder {
    public function run(): void {
        User::create(['name' => 'Admin SIGAS', 'email' => 'admin@sigas.test', 'password' => Hash::make('password'), 'role' => 'admin']);
        // DATA CONTOH - ganti dengan data hasil observasi lapangan
        $rows = [
            ['Pangkalan Daeng Rurung', 'Jl. Sultan Alauddin No. 112', 'Rappocini', -5.1707, 119.4181, 'tersedia', 12],
            ['Toko Mandiri Gas', 'Jl. Pettarani No. 45', 'Panakkukang', -5.1531, 119.4399, 'terbatas', 95],
            ['Pangkalan Ibu Hasnah', 'Jl. Hertasning Baru No. 8', 'Panakkukang', -5.1698, 119.4410, 'habis', 340],
            ['Pangkalan Bunga Ejayya', 'Jl. Borong Raya No. 21', 'Manggala', -5.1869, 119.4663, 'tersedia', 30],
            ['Warung Pak Rahman', 'Jl. Tamalate IV No. 5', 'Tamalate', -5.1914, 119.4125, 'terbatas', 180],
        ];
        User::create(['name' => 'Pak Anwar (Pengantar)', 'email' => 'pengantar1@sigas.test', 'password' => Hash::make('password'), 'role' => 'pengantar']);
        foreach ($rows as $i => [$n, $a, $ar, $lat, $lng, $st, $min]) {
            $u = User::create(['name' => $n, 'email' => 'penjual'.($i + 1).'@sigas.test', 'password' => Hash::make('password'), 'role' => 'penjual']);
            Seller::create(['user_id' => $u->id, 'name' => $n, 'address' => $a, 'area' => $ar, 'lat' => $lat, 'lng' => $lng,
                'status' => $st, 'stock' => ['tersedia'=>25,'terbatas'=>6,'habis'=>0][$st], 'stock_updated_at' => now()->subMinutes($min)]);
        }
    }
}
