<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Transaction;

class BookingPaymentService
{
    public function __construct()
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Query Midtrans Transaction Status API directly (useful on localhost without webhook).
     */
    public function syncFromMidtrans(Booking $booking): Booking
    {
        if ($booking->payment_status !== 'pending' || ! $booking->snap_token) {
            return $booking;
        }

        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '' || str_contains($serverKey, 'REPLACE_WITH')) {
            return $booking;
        }

        try {
            /** @var object $status */
            $status = Transaction::status($booking->booking_code);

            $transactionStatus = (string) ($status->transaction_status ?? '');
            $fraudStatus = (string) ($status->fraud_status ?? 'accept');
            $paymentType = isset($status->payment_type) ? (string) $status->payment_type : null;

            return $this->applyMidtransStatus($booking, $transactionStatus, $fraudStatus, $paymentType);
        } catch (\Throwable $e) {
            // 404 is expected before user chooses a payment method inside Snap popup
            if ((int) $e->getCode() !== 404 && ! str_contains($e->getMessage(), '404')) {
                Log::warning('Midtrans status sync skipped', [
                    'booking_code' => $booking->booking_code,
                    'error' => $e->getMessage(),
                ]);
            }

            return $booking;
        }
    }

    /**
     * Map Midtrans transaction/fraud status into local booking payment_status idempotently.
     */
    public function applyMidtransStatus(
        Booking $booking,
        string $transactionStatus,
        string $fraudStatus = 'accept',
        ?string $paymentType = null
    ): Booking {
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $this->markAsPaid($booking, $paymentType);
            } elseif ($fraudStatus === 'challenge') {
                Log::info('Midtrans: fraud challenge, keeping pending', ['order_id' => $booking->booking_code]);
            } else {
                $this->markAsCancelled($booking);
            }
        } elseif ($transactionStatus === 'settlement') {
            $this->markAsPaid($booking, $paymentType);
        } elseif (in_array($transactionStatus, ['cancel', 'deny'], true)) {
            $this->markAsCancelled($booking);
        } elseif ($transactionStatus === 'expire') {
            $this->markAsExpired($booking);
        } elseif ($transactionStatus === 'pending') {
            Log::info('Midtrans: payment pending', ['order_id' => $booking->booking_code]);
        }

        return $booking->fresh();
    }

    private function markAsPaid(Booking $booking, ?string $paymentType): void
    {
        if ($booking->payment_status === 'paid') {
            return;
        }

        $booking->update([
            'payment_status' => 'paid',
            'payment_method' => $paymentType ?? $booking->payment_method,
            'paid_at' => now(),
        ]);

        Log::info('Booking marked as paid', [
            'booking_code' => $booking->booking_code,
            'payment_method' => $paymentType,
        ]);
    }

    private function markAsCancelled(Booking $booking): void
    {
        if ($booking->payment_status === 'paid') {
            return;
        }

        $booking->update(['payment_status' => 'cancelled']);

        Log::info('Booking marked as cancelled', [
            'booking_code' => $booking->booking_code,
        ]);
    }

    private function markAsExpired(Booking $booking): void
    {
        if ($booking->payment_status === 'paid') {
            return;
        }

        $booking->update(['payment_status' => 'expired']);

        Log::info('Booking marked as expired', [
            'booking_code' => $booking->booking_code,
        ]);
    }
}
