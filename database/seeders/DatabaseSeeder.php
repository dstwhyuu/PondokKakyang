<?php

namespace Database\Seeders;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pondokkakyang.com'],
            [
                'name' => 'Admin Pondok Kakyang',
                'password' => Hash::make('password'),
            ]
        );

        $roomsData = [
            [
                'name' => 'Pondok Kayu Standard',
                'slug' => 'pondok-kayu-standard',
                'description' => 'Pondok kayu bergaya tradisional Bali yang hangat dan nyaman di tengah taman sejuk Bedugul. Cocok untuk pasangan atau solo traveler yang mencari ketenangan dari hiruk-pikuk kota, lengkap dengan teras pribadi untuk menikmati udara pegunungan pagi hari.',
                'price_per_night' => 350000,
                'max_guests' => 2,
                'facilities' => ['Wi-Fi Gratis', 'Air Hangat', 'Teras Pribadi', 'Teh & Kopi Bali', 'Queen Bed', 'Parkir Gratis'],
                'thumbnail' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
            [
                'name' => 'Pondok Kakyang Deluxe',
                'slug' => 'pondok-kakyang-deluxe',
                'description' => 'Kamar kabin lebih luas dengan jendela kaca besar menghadap kabut pegunungan Candikuning dan kebun hijau. Dilengkapi kamar mandi air hangat, area duduk santai, serta sarapan pagi hangat untuk dua orang.',
                'price_per_night' => 500000,
                'max_guests' => 2,
                'facilities' => ['Wi-Fi Gratis', 'Air Hangat', 'Sarapan 2 Orang', 'Balkon View Pegunungan', 'Smart TV', 'King Bed', 'Kettle Listrik'],
                'thumbnail' => 'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
            [
                'name' => 'Family Cabin Bedugul',
                'slug' => 'family-cabin-bedugul',
                'description' => 'Pilihan terbaik untuk liburan keluarga atau rombongan kecil hingga 4 tamu. Memiliki dua tempat tidur besar, ruang keluarga hangat, teras luas untuk berkumpul, dan akses mudah menuju Danau Beratan serta Kebun Raya Bedugul.',
                'price_per_night' => 850000,
                'max_guests' => 4,
                'facilities' => ['Wi-Fi Gratis', 'Air Hangat', 'Sarapan 4 Orang', '2 Double Bed', 'Ruang Keluarga', 'Smart TV', 'Teras Luas', 'Parkir Privat'],
                'thumbnail' => 'https://images.unsplash.com/photo-1449158743715-0a90ebb6d2d8?auto=format&fit=crop&w=1200&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1449158743715-0a90ebb6d2d8?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
        ];

        $createdRooms = [];
        foreach ($roomsData as $data) {
            $gallery = $data['gallery'];
            unset($data['gallery']);

            $room = Room::updateOrCreate(['slug' => $data['slug']], $data);
            $createdRooms[] = $room;

            if ($room->images()->count() === 0) {
                foreach ($gallery as $index => $imagePath) {
                    RoomImage::create([
                        'room_id' => $room->id,
                        'image_path' => $imagePath,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        $reviews = [
            [
                'guest_name' => 'Rizky Pratama',
                'rating' => 5,
                'comment' => 'Suasananya tenang banget dan udaranya sejuk khas Bedugul. Pondoknya bersih, air hangat lancar, dan dekat sekali ke Pura Ulun Danu Beratan. Pasti balik lagi!',
                'source' => 'Google Maps',
                'is_featured' => true,
            ],
            [
                'guest_name' => 'Ni Luh Sari Dewi',
                'rating' => 5,
                'comment' => 'Pelayanan ramah sekali serasa di rumah sendiri. Bangun pagi langsung disambut kabut tipis dan pemandangan hijau. Harga sangat terjangkau untuk kualitas kamar sebersih ini.',
                'source' => 'Google Maps',
                'is_featured' => true,
            ],
            [
                'guest_name' => 'Andi Wijaya',
                'rating' => 5,
                'comment' => 'Menginap bersama keluarga di Family Cabin, anak-anak senang sekali. Lokasi strategis dekat Kebun Raya dan pasar buah Candikuning. Recommended untuk staycation!',
                'source' => 'Google Maps',
                'is_featured' => true,
            ],
            [
                'guest_name' => 'Clara Natalia',
                'rating' => 5,
                'comment' => 'Hidden gem di Bedugul! Kamar kayu estetik, Wi-Fi kencang, kopi paginya mantap. Sangat cocok buat healing dari keramaian Bali selatan.',
                'source' => 'Google Maps',
                'is_featured' => true,
            ],
        ];

        if (Review::count() === 0) {
            foreach ($reviews as $review) {
                Review::create($review);
            }
        }

        // Sample booking & Agoda block so the admin dashboard has realistic initial data
        if (Booking::count() === 0 && isset($createdRooms[1])) {
            $checkIn = Carbon::today()->addDays(2);
            $checkOut = Carbon::today()->addDays(4);
            Booking::create([
                'booking_code' => 'PKB-' . now()->format('Ymd') . '-001',
                'room_id' => $createdRooms[1]->id,
                'guest_name' => 'Budi Santoso',
                'guest_email' => 'budi.santoso@example.com',
                'guest_phone' => '081234567891',
                'special_requests' => 'Check-in sekitar jam 15.00 WITA, mohon disiapkan ekstra bantal.',
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'total_nights' => 2,
                'total_price' => $createdRooms[1]->price_per_night * 2,
                'payment_status' => 'paid',
                'payment_method' => 'qris',
                'paid_at' => now()->subHours(3),
            ]);
        }

        if (BlockedDate::count() === 0 && isset($createdRooms[0])) {
            BlockedDate::create([
                'room_id' => $createdRooms[0]->id,
                'start_date' => Carbon::today()->addDays(5),
                'end_date' => Carbon::today()->addDays(7),
                'source' => 'agoda',
                'notes' => 'Reservasi masuk via Agoda (a.n. Made Putra)',
            ]);
        }
    }
}
