<?php

namespace App\Services;

use App\Helpers\ApiHelper;
use App\Interfaces\BookingRepositoryInterface;
use App\Interfaces\ScheduleRepositoryInterface;
use App\Interfaces\ServiceRepositoryInterface;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class BookingService
{
    protected BookingRepositoryInterface $bookingRepository;
    protected ServiceRepositoryInterface $serviceRepository;
    protected ScheduleRepositoryInterface $scheduleRepository;

    public function __construct(
        BookingRepositoryInterface $bookingRepository,
        ServiceRepositoryInterface $serviceRepository,
        ScheduleRepositoryInterface $scheduleRepository
    ) {
        $this->bookingRepository = $bookingRepository;
        $this->serviceRepository = $serviceRepository;
        $this->scheduleRepository = $scheduleRepository;
    }

    public function createBooking(array $data, string $userId)
    {
        $service = $this->serviceRepository->findOrFail($data['service_id']);
        $bookingDate = Carbon::parse($data['booking_date']);
        $startTime = $data['start_time'];
        
        // Calculate end time
        $endTime = ApiHelper::calculateEndTime($startTime, $service->duration);

        // 1. Validate Schedule
        $dayOfWeek = $bookingDate->dayOfWeek;
        $schedule = $this->scheduleRepository->getByServiceAndDay($service->id, $dayOfWeek);

        if (!$schedule) {
            throw ValidationException::withMessages([
                'booking_date' => ['Service is not available on this day.'],
            ]);
        }

        // 2. Validate time window
        if ($startTime < $schedule->start_time || $endTime > $schedule->end_time) {
            throw ValidationException::withMessages([
                'start_time' => ["Service only available between {$schedule->start_time} and {$schedule->end_time}"],
            ]);
        }

        // 3. Validate existing bookings (simple overlap check)
        $existingBookingsCount = Booking::where('service_id', $service->id)
            ->whereDate('booking_date', $data['booking_date'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime]);
            })
            ->count();

        if ($existingBookingsCount >= $schedule->max_bookings) {
            throw ValidationException::withMessages([
                'start_time' => ['No more slots available for this time.'],
            ]);
        }

        // 4. Create Booking
        $bookingData = [
            'booking_code' => ApiHelper::generateBookingCode(),
            'user_id' => $userId,
            'service_id' => $service->id,
            'booking_date' => $data['booking_date'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
            'total_price' => $service->price,
        ];

        $booking = $this->bookingRepository->create($bookingData);

        // 5. Create initial payment record
        $booking->payment()->create([
            'amount' => $service->price,
            'status' => 'unpaid',
        ]);

        return $booking->load(['service', 'payment']);
    }

    public function cancelBooking(string $id, string $userId, bool $isAdmin = false)
    {
        $booking = $this->bookingRepository->findOrFail($id);

        if (!$isAdmin && $booking->user_id !== $userId) {
            throw new \Exception('Unauthorized action.');
        }

        if ($booking->status === 'completed' || $booking->status === 'cancelled') {
            throw new \Exception("Cannot cancel a {$booking->status} booking.");
        }

        return $this->bookingRepository->updateStatus($id, 'cancelled');
    }

    public function getAvailableSlots(string $serviceId, string $date)
    {
        $service = $this->serviceRepository->findOrFail($serviceId);
        $carbonDate = Carbon::parse($date);
        $dayOfWeek = $carbonDate->dayOfWeek;

        $schedule = $this->scheduleRepository->getByServiceAndDay($serviceId, $dayOfWeek);

        if (!$schedule) {
            return [];
        }

        $slots = [];
        $start = Carbon::createFromFormat('H:i:s', $schedule->start_time);
        $end = Carbon::createFromFormat('H:i:s', $schedule->end_time);

        while ($start->copy()->addMinutes($service->duration)->lte($end)) {
            $slotStart = $start->format('H:i');
            $slotEnd = $start->copy()->addMinutes($service->duration)->format('H:i');

            // Check availability
            $isBooked = Booking::where('service_id', $serviceId)
                ->whereDate('booking_date', $date)
                ->where('status', '!=', 'cancelled')
                ->where(function ($query) use ($slotStart, $slotEnd) {
                    $query->whereBetween('start_time', [$slotStart, $slotEnd])
                        ->orWhereBetween('end_time', [$slotStart, $slotEnd]);
                })
                ->count() >= $schedule->max_bookings;

            $slots[] = [
                'start_time' => $slotStart,
                'end_time' => $slotEnd,
                'is_available' => !$isBooked,
            ];

            $start->addMinutes($service->duration); // Or add 30 mins interval
        }

        return $slots;
    }
}
