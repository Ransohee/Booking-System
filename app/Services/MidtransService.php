<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Get Snap Token for payment.
     */
    public function getSnapToken(Booking $booking)
    {
        $params = [
            'transaction_details' => [
                'order_id' => $booking->booking_code,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
                'phone' => $booking->user->phone,
            ],
            'item_details' => [
                [
                    'id' => $booking->service_id,
                    'price' => (int) $booking->total_price,
                    'quantity' => 1,
                    'name' => $booking->service->name,
                ]
            ],
        ];

        try {
            return Snap::getSnapToken($params);
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle Webhook notification.
     */
    public function handleNotification()
    {
        try {
            $notif = new Notification();
            
            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $orderId = $notif->order_id;
            $fraud = $notif->fraud_status;

            $booking = Booking::where('booking_code', $orderId)->first();

            if (!$booking) {
                return false;
            }

            $payment = $booking->payment;

            if ($transaction == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $this->updatePaymentStatus($booking, 'pending');
                    } else {
                        $this->updatePaymentStatus($booking, 'paid');
                    }
                }
            } else if ($transaction == 'settlement') {
                $this->updatePaymentStatus($booking, 'paid');
            } else if ($transaction == 'pending') {
                $this->updatePaymentStatus($booking, 'pending');
            } else if ($transaction == 'deny') {
                $this->updatePaymentStatus($booking, 'unpaid');
            } else if ($transaction == 'expire') {
                $this->updatePaymentStatus($booking, 'unpaid');
            } else if ($transaction == 'cancel') {
                $this->updatePaymentStatus($booking, 'unpaid');
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error: ' . $e->getMessage());
            return false;
        }
    }

    private function updatePaymentStatus(Booking $booking, string $status)
    {
        $payment = $booking->payment;
        
        if ($status === 'paid') {
            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            $booking->update(['status' => 'confirmed']);
        } else if ($status === 'pending') {
             $payment->update(['status' => 'unpaid']);
        } else {
             $payment->update(['status' => 'unpaid']);
        }
    }
}
