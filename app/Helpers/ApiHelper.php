<?php

namespace App\Helpers;

class ApiHelper
{
    /**
     * Format a standard success response array.
     */
    public static function success(mixed $data = null, string $message = 'Success'): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ];
    }

    /**
     * Format a standard error response array.
     */
    public static function error(string $message = 'Error', mixed $errors = null): array
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return $response;
    }

    /**
     * Generate a random booking code.
     */
    public static function generateBookingCode(string $prefix = 'BK'): string
    {
        return strtoupper($prefix . '-' . date('Ymd') . '-' . substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
    }

    /**
     * Calculate end time given start time and duration in minutes.
     */
    public static function calculateEndTime(string $startTime, int $durationMinutes): string
    {
        $start = \Carbon\Carbon::createFromFormat('H:i', $startTime);
        return $start->addMinutes($durationMinutes)->format('H:i');
    }

    /**
     * Get day name from day index (0=Sunday, 6=Saturday).
     */
    public static function getDayName(int $dayIndex): string
    {
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return $days[$dayIndex] ?? 'Unknown';
    }

    /**
     * Format price to currency string.
     */
    public static function formatPrice(float $price, string $currency = 'IDR'): string
    {
        return $currency . ' ' . number_format($price, 0, ',', '.');
    }
}
