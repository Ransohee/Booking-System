<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $services = Service::active()->paginate();
        return $this->paginatedResponse(ServiceResource::collection($services));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'category' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        $service = Service::create($validated);
        return $this->createdResponse(new ServiceResource($service), 'Service created successfully');
    }

    public function show($id): JsonResponse
    {
        $service = Service::findOrFail($id);
        return $this->successResponse(new ServiceResource($service));
    }

    public function update(Request $request, $id): JsonResponse
    {
        $service = Service::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'duration' => 'sometimes|required|integer|min:1',
            'category' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        $service->update($validated);
        return $this->successResponse(new ServiceResource($service), 'Service updated successfully');
    }

    public function destroy($id): JsonResponse
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return $this->successResponse(null, 'Service deleted successfully');
    }
}
