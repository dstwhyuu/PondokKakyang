<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingPaymentService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;

class BookingController extends Controller
{
    public function __construct(private readonly BookingPaymentService $paymentService)
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * POST /bookings — Validate, check availability, create booking, generate Snap token.
     */
    public function store(Request $request)
    {
        $today = Carbon::today()->format('Y-m-d');

        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:' . $today],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guest_name' => ['required', 'string', 'max:150'],
            'guest_email' => ['required', 'email', 'max:150'],
            'guest_phone' => ['required', 'string', 'max:30'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ], [
            'check_in.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'check_out.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'guest_name.required' => 'Nama lengkap wajib diisi.',
            'guest_email.required' => 'Email wajib diisi.',
            'guest_email.email' => 'Format email tidak valid.',
            'guest_phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $room = Room::where('is_active', true)->findOrFail($validated['room_id']);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];
        $nights = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
        $totalPrice = $nights * $room->price_per_night;

        $booking = DB::transaction(function () use ($room, $validated, $checkIn, $checkOut, $nights, $totalPrice) {
            Room::where('id', $room->id)->lockForUpdate()->first();

            if (! $room->isAvailableForDates($checkIn, $checkOut)) {
                throw ValidationException::withMessages([
                    'date' => 'Maaf, kamar ini sudah tidak tersedia pada tanggal yang dipilih. Silakan pilih tanggal lain.',
                ]);
            }

            $bookingCode = $this->generateUniqueBookingCode();

            return Booking::create([
                'booking_code' => $bookingCode,
                'room_id' => $room->id,
                'guest_name' => $validated['guest_name'],
                'guest_email' => $validated['guest_email'],
                'guest_phone' => $validated['guest_phone'],
                'special_requests' => $validated['special_requests'] ?? null,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'total_nights' => $nights,
                'total_price' => $totalPrice,
                'payment_status' => 'pending',
            ]);
        });

        try {
            $snapToken = $this->generateSnapToken($booking, $room);
            $booking->update(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            Log::error('Midtrans Snap token generation failed', [
                'booking_code' => $booking->booking_code,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('bookings.show', $booking->booking_code);
    }

    /**
     * GET /bookings/{booking:booking_code} — Invoice / payment page.
     * Automatically syncs pending status from Midtrans API when available.
     */
    public function show(Booking $booking): View
    {
        if ($booking->payment_status === 'pending') {
            $booking = $this->paymentService->syncFromMidtrans($booking);
        }

        $booking->load('room');

        return view('bookings.show', [
            'booking' => $booking,
            'room' => $booking->room,
            'midtransClientKey' => config('midtrans.client_key'),
            'isProduction' => config('midtrans.is_production'),
        ]);
    }

    /**
     * POST /bookings/{booking:booking_code}/sync-status — Sync status right after Snap callback.
     */
    public function syncStatus(Booking $booking): JsonResponse
    {
        $updated = $this->paymentService->syncFromMidtrans($booking);

        return response()->json([
            'payment_status' => $updated->payment_status,
            'payment_method' => $updated->payment_method,
        ]);
    }

    private function generateUniqueBookingCode(): string
    {
        $prefix = 'PKB-' . now()->format('Ymd') . '-';
        $seq = Booking::where('booking_code', 'like', $prefix . '%')->count() + 1;

        do {
            $code = $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $seq++;
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }

    private function generateSnapToken(Booking $booking, Room $room): string
    {
        $params = [
            'transaction_details' => [
                'order_id' => $booking->booking_code,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->guest_name,
                'email' => $booking->guest_email,
                'phone' => $booking->guest_phone,
            ],
            'item_details' => [
                [
                    'id' => 'ROOM-' . $room->id,
                    'price' => (int) $room->price_per_night,
                    'quantity' => (int) $booking->total_nights,
                    'name' => substr($room->name . ' (' . $booking->total_nights . ' malam)', 0, 50),
                ],
            ],
            'callbacks' => [
                'finish' => route('bookings.show', $booking->booking_code),
            ],
        ];

        return Snap::getSnapToken($params);
    }
}
