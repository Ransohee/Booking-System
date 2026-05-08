<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\CreateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Services\BookingService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use OpenApi\Attributes as OA;

class BookingController extends Controller
{
    use ApiResponseTrait;

    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    #[OA\Get(
        path: "/api/bookings",
        summary: "List all bookings",
        tags: ["Bookings"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "status",
                in: "query",
                description: "Filter by status",
                required: false,
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "List of bookings")
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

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

    #[OA\Post(
        path: "/api/bookings",
        summary: "Create a new booking",
        tags: ["Bookings"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["service_id", "booking_date", "start_time"],
                properties: [
                    new OA\Property(property: "service_id", type: "string", format: "uuid"),
                    new OA\Property(property: "booking_date", type: "string", format: "date", example: "2024-05-10"),
                    new OA\Property(property: "start_time", type: "string", example: "09:00"),
                    new OA\Property(property: "notes", type: "string", example: "Special requirements")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Booking created successfully")
        ]
    )]
    public function store(CreateBookingRequest $request): JsonResponse
    {
        try {
            $booking = $this->bookingService->createBooking($request->validated(), $request->user()->id);
            return $this->createdResponse(new BookingResource($booking), 'Booking created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    #[OA\Get(
        path: "/api/bookings/{id}",
        summary: "Get booking details",
        tags: ["Bookings"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Booking ID",
                required: true,
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Booking details")
        ]
    )]
    public function show($id): JsonResponse
    {
        $booking = \App\Models\Booking::with(['user', 'service', 'payment'])->findOrFail($id);
        
        // Authorization check
        if (!auth()->user()->hasRole('admin') && $booking->user_id !== auth()->id()) {
            return $this->forbiddenResponse();
        }

        return $this->successResponse(new BookingResource($booking));
    }

    #[OA\Put(
        path: "/api/bookings/{id}/cancel",
        summary: "Cancel a booking",
        tags: ["Bookings"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Booking ID",
                required: true,
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Booking cancelled successfully")
        ]
    )]
    public function cancel($id): JsonResponse
    {
        try {
            $this->bookingService->cancelBooking($id, auth()->id(), auth()->user()->hasRole('admin'));
            return $this->successResponse(null, 'Booking cancelled successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    #[OA\Get(
        path: "/api/bookings/available-slots",
        summary: "Get available slots for a service",
        tags: ["Bookings"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "service_id",
                in: "query",
                required: true,
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "date",
                in: "query",
                required: true,
                schema: new OA\Schema(type: "string", format: "date")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Available slots")
        ]
    )]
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
