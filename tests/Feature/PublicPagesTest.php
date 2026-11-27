<?php

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_active_rooms_and_reviews(): void
    {
        Room::create([
            'name' => 'Pondok Kayu Standard',
            'slug' => 'pondok-kayu-standard',
            'description' => 'Pondok nyaman di Bedugul',
            'price_per_night' => 350000,
            'max_guests' => 2,
            'facilities' => ['Wi-Fi', 'Air Hangat'],
            'is_active' => true,
        ]);

        Review::create([
            'guest_name' => 'Rizky Pratama',
            'rating' => 5,
            'comment' => 'Suasana tenang dan bersih.',
            'source' => 'Google Maps',
            'is_featured' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Pondok Kayu Standard');
        $response->assertSee('Rizky Pratama');

        $this->get('/rooms')
            ->assertStatus(200)
            ->assertSee('Pondok Kayu Standard')
            ->assertSee('Kuliner Hangat Pondok');
    }

    public function test_availability_and_room_detail_respect_blocked_and_booked_dates(): void
    {
        $roomA = Room::create([
            'name' => 'Pondok Kayu Standard',
            'slug' => 'pondok-kayu-standard',
            'description' => 'Pondok nyaman di Bedugul',
            'price_per_night' => 350000,
            'max_guests' => 2,
            'is_active' => true,
        ]);

        $roomB = Room::create([
            'name' => 'Pondok Kakyang Deluxe',
            'slug' => 'pondok-kakyang-deluxe',
            'description' => 'Kamar kabin lebih luas',
            'price_per_night' => 500000,
            'max_guests' => 2,
            'is_active' => true,
        ]);

        $checkIn = Carbon::today()->addDays(5)->format('Y-m-d');
        $checkOut = Carbon::today()->addDays(7)->format('Y-m-d');

        BlockedDate::create([
            'room_id' => $roomA->id,
            'start_date' => $checkIn,
            'end_date' => $checkOut,
            'source' => 'agoda',
        ]);

        $availResponse = $this->get("/availability?check_in={$checkIn}&check_out={$checkOut}&guests=2");
        $availResponse->assertStatus(200);
        $availResponse->assertDontSee('Pondok Kayu Standard');
        $availResponse->assertSee('Pondok Kakyang Deluxe');

        // Same-day checkout -> checkin should be allowed
        $nextIn = $checkOut;
        $nextOut = Carbon::today()->addDays(8)->format('Y-m-d');
        $checkJson = $this->getJson("/rooms/{$roomA->slug}/check-dates?check_in={$nextIn}&check_out={$nextOut}");
        $checkJson->assertStatus(200)->assertJson([
            'available' => true,
            'nights' => 1,
            'total_price' => 350000,
        ]);

        // Paid booking overlaps
        Booking::create([
            'booking_code' => 'PKB-TEST-001',
            'room_id' => $roomB->id,
            'guest_name' => 'Tamu Test',
            'guest_email' => 'tamu@example.com',
            'guest_phone' => '08123456789',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_nights' => 2,
            'total_price' => 1000000,
            'payment_status' => 'paid',
        ]);

        $detailResponse = $this->get("/rooms/{$roomB->slug}?check_in={$checkIn}&check_out={$checkOut}");
        $detailResponse->assertStatus(200)->assertSee('Tanggal Terisi');
    }
}
