<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\MidtransService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use ApiResponseTrait;

    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Get checkout token for a booking.
     */
    public function checkout($bookingId): JsonResponse
    {
        $booking = Booking::with(['user', 'service'])->findOrFail($bookingId);

        // Authorization check
        if ($booking->user_id !== auth()->id()) {
            return $this->forbiddenResponse();
        }

        if ($booking->status === 'confirmed' || $booking->status === 'completed') {
            return $this->errorResponse('Booking is already confirmed or completed.');
        }

        $snapToken = $this->midtransService->getSnapToken($booking);

        if (!$snapToken) {
            return $this->errorResponse('Failed to generate payment token.');
        }

        return $this->successResponse([
            'snap_token' => $snapToken,
            'booking_code' => $booking->booking_code,
            'amount' => $booking->total_price,
        ], 'Checkout token generated');
    }

    /**
     * Handle Midtrans Webhook Notification.
     */
    public function webhook(Request $request): JsonResponse
    {
        $success = $this->midtransService->handleNotification();

        if ($success) {
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error'], 400);
    }
}
