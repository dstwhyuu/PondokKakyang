<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::query()
            ->where('is_active', true)
            ->orderBy('price_per_night')
            ->get();

        return view('rooms.index', compact('rooms'));
    }

    public function availability(Request $request): View
    {
        $today = Carbon::today()->format('Y-m-d');
        $defaultCheckIn = Carbon::today()->addDay()->format('Y-m-d');
        $defaultCheckOut = Carbon::today()->addDays(2)->format('Y-m-d');

        $validated = $request->validate([
            'check_in' => ['nullable', 'date', 'after_or_equal:' . $today],
            'check_out' => ['nullable', 'date', 'after:check_in'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:10'],
        ], [
            'check_in.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'check_out.after' => 'Tanggal check-out harus setelah tanggal check-in.',
        ]);

        $checkIn = $validated['check_in'] ?? $defaultCheckIn;
        $checkOut = $validated['check_out'] ?? $defaultCheckOut;
        $guests = (int) ($validated['guests'] ?? 2);

        if (Carbon::parse($checkOut)->lte(Carbon::parse($checkIn))) {
            $checkOut = Carbon::parse($checkIn)->addDay()->format('Y-m-d');
        }

        $nights = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));

        $rooms = Room::query()
            ->where('is_active', true)
            ->orderBy('price_per_night')
            ->get()
            ->map(function (Room $room) use ($checkIn, $checkOut, $guests) {
                $room->available_for_dates = $room->isAvailableForDates($checkIn, $checkOut);
                $room->fits_guests = $room->max_guests >= $guests;
                return $room;
            });

        $availableRooms = $rooms->filter(fn (Room $room) => $room->available_for_dates && $room->fits_guests);

        return view('availability', [
            'rooms' => $availableRooms,
            'allRoomsCount' => $rooms->count(),
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'nights' => $nights,
        ]);
    }

    public function show(Room $room, Request $request): View
    {
        abort_unless($room->is_active, 404);

        $room->load('images');

        $checkIn = $request->query('check_in', Carbon::today()->addDay()->format('Y-m-d'));
        $checkOut = $request->query('check_out', Carbon::today()->addDays(2)->format('Y-m-d'));

        if (! strtotime($checkIn) || Carbon::parse($checkIn)->lt(Carbon::today())) {
            $checkIn = Carbon::today()->addDay()->format('Y-m-d');
        }
        if (! strtotime($checkOut) || Carbon::parse($checkOut)->lte(Carbon::parse($checkIn))) {
            $checkOut = Carbon::parse($checkIn)->addDay()->format('Y-m-d');
        }

        $nights = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
        $isAvailable = $room->isAvailableForDates($checkIn, $checkOut);
        $totalPrice = $nights * $room->price_per_night;

        $otherRooms = Room::query()
            ->where('is_active', true)
            ->where('id', '!=', $room->id)
            ->orderBy('price_per_night')
            ->get();

        return view('rooms.show', compact(
            'room',
            'checkIn',
            'checkOut',
            'nights',
            'isAvailable',
            'totalPrice',
            'otherRooms'
        ));
    }

    public function checkDates(Room $room, Request $request): JsonResponse
    {
        abort_unless($room->is_active, 404);

        $validated = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
        ]);

        $nights = Carbon::parse($validated['check_in'])->diffInDays(Carbon::parse($validated['check_out']));
        $available = $room->isAvailableForDates($validated['check_in'], $validated['check_out']);

        return response()->json([
            'available' => $available,
            'nights' => $nights,
            'price_per_night' => $room->price_per_night,
            'total_price' => $nights * $room->price_per_night,
        ]);
    }
}
