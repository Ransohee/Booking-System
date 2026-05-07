<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\CreateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Services\BookingService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    use ApiResponseTrait;

    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $filters = $request->only(['status']);
        
        if ($user->hasRole('admin')) {
            $bookings = \App\Models\Booking::with(['user', 'service'])->latest()->paginate();
        } else {
            $bookings = \App\Models\Booking::where('user_id', $user->id)
                ->with(['service', 'payment'])
                ->latest()
                ->paginate();
        }

        return $this->paginatedResponse(BookingResource::collection($bookings));
    }

    public function store(CreateBookingRequest $request): JsonResponse
    {
        try {
            $booking = $this->bookingService->createBooking($request->validated(), $request->user()->id);
            return $this->createdResponse(new BookingResource($booking), 'Booking created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function show($id): JsonResponse
    {
        $booking = \App\Models\Booking::with(['user', 'service', 'payment'])->findOrFail($id);
        
        // Authorization check
        if (!auth()->user()->hasRole('admin') && $booking->user_id !== auth()->id()) {
            return $this->forbiddenResponse();
        }

        return $this->successResponse(new BookingResource($booking));
    }

    public function cancel($id): JsonResponse
    {
        try {
            $this->bookingService->cancelBooking($id, auth()->id(), auth()->user()->hasRole('admin'));
            return $this->successResponse(null, 'Booking cancelled successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function availableSlots(Request $request): JsonResponse
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $slots = $this->bookingService->getAvailableSlots($request->service_id, $request->date);
        return $this->successResponse($slots);
    }
}
