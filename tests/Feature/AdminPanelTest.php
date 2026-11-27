<?php

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Pondok Kakyang',
            'email' => 'admin@pondokkakyang.com',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_admin_login_page_is_accessible_and_protects_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_authenticated_admin_can_access_dashboard_and_all_resources(): void
    {
        $room = Room::create([
            'name' => 'Pondok Kayu Standard',
            'slug' => 'pondok-kayu-standard',
            'description' => 'Pondok nyaman',
            'price_per_night' => 350000,
            'max_guests' => 2,
            'facilities' => ['Wi-Fi', 'Air Hangat'],
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'PKB-ADM-001',
            'room_id' => $room->id,
            'guest_name' => 'Tamu Admin Test',
            'guest_email' => 'tamu@example.com',
            'guest_phone' => '081234567890',
            'check_in' => Carbon::today()->addDays(2),
            'check_out' => Carbon::today()->addDays(4),
            'total_nights' => 2,
            'total_price' => 700000,
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'paid_at' => now(),
        ]);

        BlockedDate::create([
            'room_id' => $room->id,
            'start_date' => Carbon::today()->addDays(8),
            'end_date' => Carbon::today()->addDays(10),
            'source' => 'agoda',
            'notes' => 'Agoda test',
        ]);

        Review::create([
            'guest_name' => 'Rizky',
            'rating' => 5,
            'comment' => 'Mantap',
            'source' => 'Google Maps',
            'is_featured' => true,
        ]);

        $this->actingAs($this->admin);

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Total Pesanan Masuk')
            ->assertSee('Pesanan Terbaru')
            ->assertSee('PKB-ADM-001');

        $this->get('/admin/rooms')->assertStatus(200)->assertSee('Pondok Kayu Standard');
        $this->get('/admin/rooms/create')->assertStatus(200);
        $this->get('/admin/bookings')->assertStatus(200)->assertSee('PKB-ADM-001');
        $this->get('/admin/blocked-dates')->assertStatus(200)->assertSee('Agoda test');
        $this->get('/admin/blocked-dates/create')->assertStatus(200);
        $this->get('/admin/reviews')->assertStatus(200)->assertSee('Rizky');
    }
}
