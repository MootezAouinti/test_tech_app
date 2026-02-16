<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customerService,
        private CustomerRepositoryInterface $customers
    ) {}

    /**
     * @OA\Get(
     *   path="/api/customers",
     *   summary="List customers",
     *   tags={"Customers"},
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
     *       @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Customer"))
     *     )
     *   ),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        return response()->json($this->customers->paginate($perPage));
    }

    /**
     * @OA\Post(
     *   path="/api/customers",
     *   summary="Create customer",
     *   tags={"Customers"},
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/CustomerCreate")),
     *   @OA\Response(response=201, description="Created", @OA\JsonContent(ref="#/components/schemas/Customer")),
     *   @OA\Response(response=422, description="Validation error", @OA\JsonContent(ref="#/components/schemas/Error")),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['required','string','max:255'],
            'email'   => ['required','email','max:255','unique:customers,email'],
            'phone'   => ['nullable','string','max:50'],
            'address' => ['nullable','string','max:255'],
        ]);

        $customer = $this->customerService->create($validated);
        return response()->json($customer, 201);
    }

    /**
     * @OA\Get(
     *   path="/api/customers/{customer_id}",
     *   summary="Show customer",
     *   tags={"Customers"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="customer_id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Customer")),
     *   @OA\Response(response=404, description="Not found"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function show(int $customer_id): JsonResponse
    {
        $customer = $this->customers->find($customer_id);
        if (! $customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json($customer);
    }

    /**
     * @OA\Put(
     *   path="/api/customers/{customer_id}",
     *   summary="Update customer",
     *   tags={"Customers"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="customer_id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/CustomerUpdate")),
     *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Customer")),
     *   @OA\Response(response=404, description="Not found"),
     *   @OA\Response(response=422, description="Validation error", @OA\JsonContent(ref="#/components/schemas/Error")),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function update(Request $request, int $customer_id): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['sometimes','string','max:255'],
            'email'   => ['sometimes','email','max:255', Rule::unique('customers','email')->ignore($customer_id)],
            'phone'   => ['sometimes','nullable','string','max:50'],
            'address' => ['sometimes','nullable','string','max:255'],
        ]);

        $updated = $this->customerService->update($customer_id, $validated);
        if (! $updated) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json($updated);
    }

    /**
     * @OA\Delete(
     *   path="/api/customers/{customer_id}",
     *   summary="Delete customer",
     *   tags={"Customers"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(name="customer_id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(
     *     response=200,
     *     description="Deleted",
     *     @OA\JsonContent(type="object", @OA\Property(property="message", type="string", example="Customer deleted"))
     *   ),
     *   @OA\Response(response=404, description="Not found"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function destroy(int $customer_id): JsonResponse
    {
        $ok = $this->customerService->delete($customer_id);
        if (! $ok) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json(['message' => 'Customer deleted']);
    }
}
