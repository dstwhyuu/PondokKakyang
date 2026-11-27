<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function __construct(private readonly BookingPaymentService $paymentService)
    {
    }

    /**
     * POST /api/midtrans/webhook
     *
     * Receives payment notification from Midtrans, verifies signature key,
     * and updates booking payment status via BookingPaymentService.
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        Log::info('Midtrans webhook received', ['order_id' => $payload['order_id'] ?? 'unknown']);

        $serverKey = config('midtrans.server_key');
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (! hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Midtrans webhook: invalid signature', ['order_id' => $orderId]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $booking = Booking::where('booking_code', $orderId)->first();

        if (! $booking) {
            Log::warning('Midtrans webhook: booking not found', ['order_id' => $orderId]);
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
        $paymentType = isset($payload['payment_type']) ? (string) $payload['payment_type'] : null;

        Log::info('Midtrans webhook processing', [
            'order_id' => $orderId,
            'transaction_status' => $transactionStatus,
            'fraud_status' => $fraudStatus,
            'payment_type' => $paymentType,
        ]);

        $this->paymentService->applyMidtransStatus($booking, $transactionStatus, $fraudStatus, $paymentType);

        return response()->json(['message' => 'OK']);
    }
}
