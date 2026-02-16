<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ServiceService;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceService $serviceService,
        private ServiceRepositoryInterface $services
    ) {}

    /**
     * @OA\Get(
     *   path="/api/services",
     *   summary="List services",
     *   tags={"Services"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(
     *     name="per_page",
     *     in="query",
     *     required=false,
     *     @OA\Schema(type="integer"),
     *     example=15
     *   ),
     *   @OA\Response(
     *     response=200,
     *     description="OK",
     *     @OA\JsonContent(
     *       type="object",
     *       @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Service"))
     *     )
     *   ),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        return response()->json($this->services->paginate($perPage));
    }

    /**
     * @OA\Post(
     *   path="/api/services",
     *   summary="Create service",
     *   tags={"Services"},
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ServiceCreate")),
     *   @OA\Response(response=201, description="Created", @OA\JsonContent(ref="#/components/schemas/Service")),
     *   @OA\Response(response=422, description="Validation error", @OA\JsonContent(ref="#/components/schemas/Error")),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required','integer','exists:customers,id'],
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status'      => ['required', Rule::in(['pending','in_progress','completed'])],
            'price'       => ['required','numeric','min:0'],
            'started_at'  => ['nullable','date'],
            'ended_at'    => ['nullable','date','after_or_equal:started_at'],
        ]);

        $service = $this->serviceService->create($validated);
        return response()->json($service, 201);
    }

    /**
     * @OA\Get(
     *   path="/api/services/{service_id}",
     *   summary="Show service",
     *   tags={"Services"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="service_id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Service")),
     *   @OA\Response(response=404, description="Not found"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function show(int $service_id): JsonResponse
    {
        $service = $this->services->find($service_id);
        if (! $service) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        return response()->json($service);
    }

    /**
     * @OA\Put(
     *   path="/api/services/{service_id}",
     *   summary="Update service",
     *   tags={"Services"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="service_id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ServiceUpdate")),
     *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Service")),
     *   @OA\Response(response=404, description="Not found"),
     *   @OA\Response(response=422, description="Validation error", @OA\JsonContent(ref="#/components/schemas/Error")),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function update(Request $request, int $service_id): JsonResponse
    {
        $validated = $request->validate([
            'title'       => ['sometimes','string','max:255'],
            'description' => ['sometimes','nullable','string'],
            'status'      => ['sometimes', Rule::in(['pending','in_progress','completed'])],
            'price'       => ['sometimes','numeric','min:0'],
            'started_at'  => ['sometimes','nullable','date'],
            'ended_at'    => ['sometimes','nullable','date','after_or_equal:started_at'],
            'customer_id' => ['sometimes','integer','exists:customers,id'],
        ]);

        $updated = $this->serviceService->update($service_id, $validated);
        if (! $updated) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        return response()->json($updated);
    }

    /**
     * @OA\Delete(
     *   path="/api/services/{service_id}",
     *   summary="Delete service",
     *   tags={"Services"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="service_id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(
     *     response=200,
     *     description="Deleted",
     *     @OA\JsonContent(type="object", @OA\Property(property="message", type="string", example="Service deleted"))
     *   ),
     *   @OA\Response(response=404, description="Not found"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function destroy(int $service_id): JsonResponse
    {
        $ok = $this->serviceService->delete($service_id);
        if (! $ok) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        return response()->json(['message' => 'Service deleted']);
    }

    /**
     * @OA\Get(
     *   path="/api/customers/{customer_id}/services",
     *   summary="List services of a customer",
     *   tags={"Services"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="customer_id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(
     *     response=200,
     *     description="OK",
     *     @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Service"))
     *   ),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function byCustomer(int $customer_id): JsonResponse
    {
        return response()->json($this->services->byCustomer($customer_id));
    }
}
