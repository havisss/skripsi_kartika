<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Admin CV Budi Luhur',
            'email' => 'admin@budiluhur.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Budi Luhur No. 12, Surabaya',
        ]);

        User::create([
            'name' => 'Pimpinan CV Budi Luhur',
            'email' => 'pimpinan@budiluhur.com',
            'password' => Hash::make('pimpinan123'),
            'role' => 'pimpinan',
            'phone' => '081234567891',
            'address' => 'Jl. Budi Luhur No. 12, Surabaya',
        ]);

        User::create([
            'name' => 'Kartika (Customer)',
            'email' => 'kartika@gmail.com',
            'password' => Hash::make('kartika123'),
            'role' => 'customer',
            'phone' => '081234567892',
            'address' => 'Jl. Mawar Indah No. 45, Malang',
        ]);

        // 2. Seed Categories
        $cctvCat = Category::create(['name' => 'CCTV & Security', 'slug' => 'cctv-security']);
        $printerCat = Category::create(['name' => 'Office Printer & Photocopier', 'slug' => 'office-printer-photocopier']);
        $serviceCat = Category::create(['name' => 'Jasa & Pemasangan', 'slug' => 'jasa-pemasangan']);

        // 3. Seed Products (Barang, Jasa, Paket)
        Product::create([
            'category_id' => $cctvCat->id,
            'name' => 'CCTV Hikvision 2MP Indoor Dome',
            'slug' => 'cctv-hikvision-2mp-indoor-dome',
            'description' => 'Kamera CCTV Hikvision dengan resolusi 2 Megapixel, cocok untuk kebutuhan keamanan dalam ruangan. Dilengkapi dengan sensor infra merah untuk malam hari.',
            'price' => 350000.00,
            'stock' => 30,
            'type' => 'barang',
            'image' => 'products/cctv-hikvision-2mp-indoor-dome.png',
        ]);

        Product::create([
            'category_id' => $cctvCat->id,
            'name' => 'IP Camera Xiaomi 360 Smart Home',
            'slug' => 'ip-camera-xiaomi-360-smart-home',
            'description' => 'Kamera IP pintar Xiaomi 360 derajat dengan fitur AI deteksi gerakan dan pembicaraan dua arah. Mudah dikendalikan via smartphone.',
            'price' => 450000.00,
            'stock' => 15,
            'type' => 'barang',
            'image' => 'products/ip-camera-xiaomi-360-smart-home.png',
        ]);

        Product::create([
            'category_id' => $printerCat->id,
            'name' => 'Mesin Fotokopi Canon iR 2006N',
            'slug' => 'mesin-fotokopi-canon-ir-2006n',
            'description' => 'Mesin fotokopi multifungsi untuk print, scan, dan copy ukuran kertas hingga A3. Ideal untuk kantor skala menengah.',
            'price' => 16500000.00,
            'stock' => 5,
            'type' => 'barang',
            'image' => 'products/mesin-fotokopi-canon-ir-2006n.webp',
        ]);

        Product::create([
            'category_id' => $serviceCat->id,
            'name' => 'Jasa Pemasangan CCTV (Per Kamera)',
            'slug' => 'jasa-pemasangan-cctv-per-kamera',
            'description' => 'Layanan instalasi kabel, mounting kamera CCTV, setting DVR, dan online view ke HP/Smartphone. Berlaku untuk 1 unit kamera.',
            'price' => 125000.00,
            'stock' => null, // Jasa tidak memiliki stok
            'type' => 'jasa',
            'image' => 'products/jasa-pemasangan-cctv-per-kamera.jpg',
        ]);

        Product::create([
            'category_id' => $serviceCat->id,
            'name' => 'Paket CCTV Hikvision 4 Kamera + Pasang',
            'slug' => 'paket-cctv-hikvision-4-kamera-pasang',
            'description' => 'Paket lengkap berisi: 4 Unit Kamera CCTV Hikvision 2MP, 1 Unit DVR 4 Channel, 1 Unit HDD 1TB, Kabel Coaxial 50m, Power Supply, serta GRATIS Jasa Pemasangan dan Setting Online.',
            'price' => 2750000.00,
            'stock' => 10, // Paket perangkat keras yang memiliki stok terbatas
            'type' => 'paket',
            'image' => 'products/paket-cctv-hikvision-4-kamera-pasang.jpg',
        ]);

        Product::create([
            'category_id' => $serviceCat->id,
            'name' => 'Jasa Servis & Maintenance Mesin Fotokopi',
            'slug' => 'jasa-servis-maintenance-mesin-fotokopi',
            'description' => 'Layanan perawatan rutin, pembersihan drum, pengisian toner, serta perbaikan error mesin fotokopi Canon/Epson di lokasi klien.',
            'price' => 250000.00,
            'stock' => null, // Jasa tidak memiliki stok
            'type' => 'jasa',
            'image' => 'products/jasa-servis-maintenance-mesin-fotokopi.jpg',
        ]);
    }
}
