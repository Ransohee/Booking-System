<?php

namespace App\Services;

use App\Interfaces\BookingRepositoryInterface;
use App\Interfaces\PaymentRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;

class DashboardService
{
    protected BookingRepositoryInterface $bookingRepository;
    protected PaymentRepositoryInterface $paymentRepository;
    protected UserRepositoryInterface $userRepository;

    public function __construct(
        BookingRepositoryInterface $bookingRepository,
        PaymentRepositoryInterface $paymentRepository,
        UserRepositoryInterface $userRepository
    ) {
        $this->bookingRepository = $bookingRepository;
        $this->paymentRepository = $paymentRepository;
        $this->userRepository = $userRepository;
    }

    public function getAdminStats(): array
    {
        $bookingStats = $this->bookingRepository->getStatistics();
        $paymentStats = $this->paymentRepository->getRevenueStatistics();
        
        return [
            'total_users' => \App\Models\User::count(),
            'total_bookings' => $bookingStats['total_bookings'],
            'total_revenue' => $paymentStats['total_revenue'],
            'pending_bookings' => $bookingStats['pending_bookings'],
            'confirmed_bookings' => $bookingStats['confirmed_bookings'],
            'recent_bookings' => $this->bookingRepository->getUpcomingBookings(5),
            'recent_payments' => $paymentStats['recent_payments'],
        ];
    }
}
