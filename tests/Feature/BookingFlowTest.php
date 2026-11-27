<?php

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->room = Room::create([
            'name' => 'Pondok Kayu Standard',
            'slug' => 'pondok-kayu-standard',
            'description' => 'Pondok nyaman di Bedugul',
            'price_per_night' => 350000,
            'max_guests' => 2,
            'facilities' => ['Wi-Fi', 'Air Hangat'],
            'is_active' => true,
        ]);
    }

    public function test_booking_stores_record_and_redirects_to_invoice(): void
    {
        $checkIn = Carbon::today()->addDays(10)->format('Y-m-d');
        $checkOut = Carbon::today()->addDays(12)->format('Y-m-d');

        $response = $this->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guest_name' => 'Budi Santoso',
            'guest_email' => 'budi@example.com',
            'guest_phone' => '081234567890',
            'special_requests' => 'Extra bantal',
        ]);

        $this->assertDatabaseCount('bookings', 1);

        $booking = Booking::first();
        $this->assertEquals('pending', $booking->payment_status);
        $this->assertEquals(2, $booking->total_nights);
        $this->assertEquals(700000, $booking->total_price);
        $this->assertEquals($this->room->id, $booking->room_id);
        $this->assertStringStartsWith('PKB-', $booking->booking_code);

        $response->assertRedirect(route('bookings.show', $booking->booking_code));
    }

    public function test_booking_rejects_overlapping_blocked_dates(): void
    {
        $checkIn = Carbon::today()->addDays(5)->format('Y-m-d');
        $checkOut = Carbon::today()->addDays(7)->format('Y-m-d');

        BlockedDate::create([
            'room_id' => $this->room->id,
            'start_date' => $checkIn,
            'end_date' => $checkOut,
            'source' => 'agoda',
        ]);

        $response = $this->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guest_name' => 'Clara Natalia',
            'guest_email' => 'clara@example.com',
            'guest_phone' => '081234567891',
        ]);

        $this->assertDatabaseCount('bookings', 0);
        $response->assertSessionHasErrors('date');
    }

    public function test_booking_rejects_overlapping_existing_booking(): void
    {
        $checkIn = Carbon::today()->addDays(3)->format('Y-m-d');
        $checkOut = Carbon::today()->addDays(5)->format('Y-m-d');

        Booking::create([
            'booking_code' => 'PKB-TEST-001',
            'room_id' => $this->room->id,
            'guest_name' => 'Existing Guest',
            'guest_email' => 'existing@example.com',
            'guest_phone' => '08111111111',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_nights' => 2,
            'total_price' => 700000,
            'payment_status' => 'paid',
        ]);

        $response = $this->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'check_in' => Carbon::today()->addDays(4)->format('Y-m-d'),
            'check_out' => Carbon::today()->addDays(6)->format('Y-m-d'),
            'guest_name' => 'New Guest',
            'guest_email' => 'new@example.com',
            'guest_phone' => '08122222222',
        ]);

        $this->assertDatabaseCount('bookings', 1);
        $response->assertSessionHasErrors('date');
    }

    public function test_booking_validates_required_fields(): void
    {
        $response = $this->post(route('bookings.store'), []);

        $response->assertSessionHasErrors([
            'room_id',
            'check_in',
            'check_out',
            'guest_name',
            'guest_email',
            'guest_phone',
        ]);
    }

    public function test_invoice_page_shows_booking_details(): void
    {
        $booking = Booking::create([
            'booking_code' => 'PKB-20261126-001',
            'room_id' => $this->room->id,
            'guest_name' => 'Andi Wijaya',
            'guest_email' => 'andi@example.com',
            'guest_phone' => '081234567890',
            'check_in' => Carbon::today()->addDays(3),
            'check_out' => Carbon::today()->addDays(5),
            'total_nights' => 2,
            'total_price' => 700000,
            'payment_status' => 'pending',
        ]);

        $response = $this->get(route('bookings.show', 'PKB-20261126-001'));

        $response->assertStatus(200);
        $response->assertSee('PKB-20261126-001');
        $response->assertSee('Andi Wijaya');
        $response->assertSee('Menunggu Pembayaran');
        $response->assertSee('Pondok Kayu Standard');
    }

    public function test_webhook_marks_booking_as_paid(): void
    {
        $booking = Booking::create([
            'booking_code' => 'PKB-WEBHOOK-001',
            'room_id' => $this->room->id,
            'guest_name' => 'Webhook Tamu',
            'guest_email' => 'webhook@example.com',
            'guest_phone' => '081234567890',
            'check_in' => Carbon::today()->addDays(3),
            'check_out' => Carbon::today()->addDays(5),
            'total_nights' => 2,
            'total_price' => 700000,
            'payment_status' => 'pending',
        ]);

        $serverKey = config('midtrans.server_key');
        $orderId = 'PKB-WEBHOOK-001';
        $statusCode = '200';
        $grossAmount = '700000.00';
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        $response = $this->postJson('/api/midtrans/webhook', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signatureKey,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
        ]);

        $response->assertStatus(200)->assertJson(['message' => 'OK']);

        $booking->refresh();
        $this->assertEquals('paid', $booking->payment_status);
        $this->assertEquals('qris', $booking->payment_method);
        $this->assertNotNull($booking->paid_at);
    }

    public function test_webhook_rejects_invalid_signature(): void
    {
        $booking = Booking::create([
            'booking_code' => 'PKB-SIG-001',
            'room_id' => $this->room->id,
            'guest_name' => 'Sig Tamu',
            'guest_email' => 'sig@example.com',
            'guest_phone' => '081234567890',
            'check_in' => Carbon::today()->addDays(3),
            'check_out' => Carbon::today()->addDays(5),
            'total_nights' => 2,
            'total_price' => 700000,
            'payment_status' => 'pending',
        ]);

        $response = $this->postJson('/api/midtrans/webhook', [
            'order_id' => 'PKB-SIG-001',
            'status_code' => '200',
            'gross_amount' => '700000.00',
            'signature_key' => 'invalid-signature-key',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ]);

        $response->assertStatus(403);

        $booking->refresh();
        $this->assertEquals('pending', $booking->payment_status);
    }

    public function test_webhook_expires_booking_on_expire_status(): void
    {
        $booking = Booking::create([
            'booking_code' => 'PKB-EXP-001',
            'room_id' => $this->room->id,
            'guest_name' => 'Expire Tamu',
            'guest_email' => 'expire@example.com',
            'guest_phone' => '081234567890',
            'check_in' => Carbon::today()->addDays(3),
            'check_out' => Carbon::today()->addDays(5),
            'total_nights' => 2,
            'total_price' => 700000,
            'payment_status' => 'pending',
        ]);

        $serverKey = config('midtrans.server_key');
        $orderId = 'PKB-EXP-001';
        $statusCode = '407';
        $grossAmount = '700000.00';
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        $response = $this->postJson('/api/midtrans/webhook', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signatureKey,
            'transaction_status' => 'expire',
            'payment_type' => 'bank_transfer',
        ]);

        $response->assertStatus(200);

        $booking->refresh();
        $this->assertEquals('expired', $booking->payment_status);
    }

    public function test_sync_status_endpoint_returns_booking_payment_status(): void
    {
        $booking = Booking::create([
            'booking_code' => 'PKB-SYNC-001',
            'room_id' => $this->room->id,
            'guest_name' => 'Sync Tamu',
            'guest_email' => 'sync@example.com',
            'guest_phone' => '081234567890',
            'check_in' => Carbon::today()->addDays(8),
            'check_out' => Carbon::today()->addDays(10),
            'total_nights' => 2,
            'total_price' => 700000,
            'payment_status' => 'pending',
        ]);

        $response = $this->postJson(route('bookings.sync', $booking->booking_code));

        $response->assertStatus(200)->assertJson([
            'payment_status' => 'pending',
        ]);
    }
}
