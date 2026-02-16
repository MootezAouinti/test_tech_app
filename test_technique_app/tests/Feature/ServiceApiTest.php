<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ServiceApiTest extends TestCase
{
    use RefreshDatabase;

    private function auth(): void
    {
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_index_requires_auth(): void
    {
        $this->getJson('/api/services')->assertUnauthorized();
    }

    public function test_can_list_services(): void
    {
        $this->auth();
        Service::factory()->count(2)->create();

        $this->getJson('/api/services')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_store_validates_input(): void
    {
        $this->auth();
        $this->postJson('/api/services', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['customer_id','title','status','price']);
    }

    public function test_can_create_service(): void
    {
        $this->auth();
        $customer = Customer::factory()->create();

        $payload = [
            'customer_id' => $customer->id,
            'title'       => 'Website Maintenance',
            'description' => 'Monthly updates',
            'status'      => 'in_progress',
            'price'       => 500,
        ];

        $this->postJson('/api/services', $payload)
             ->assertCreated()
             ->assertJsonPath('title', 'Website Maintenance')
             ->assertJsonPath('customer_id', $customer->id);

        $this->assertDatabaseHas('services', [
            'customer_id' => $customer->id,
            'title' => 'Website Maintenance',
        ]);
    }

    public function test_can_show_service(): void
    {
        $this->auth();
        $service = Service::factory()->create();

        $this->getJson("/api/services/{$service->id}")
            ->assertOk()
            ->assertJsonPath('id', $service->id);
    }

    public function test_can_update_service(): void
    {
        $this->auth();
        $service = Service::factory()->create(['status' => 'pending']);

        $this->putJson("/api/services/{$service->id}", ['status' => 'completed'])
             ->assertOk()
             ->assertJsonPath('status', 'completed');

        $this->assertDatabaseHas('services', ['id' => $service->id, 'status' => 'completed']);
    }

    public function test_can_delete_service(): void
    {
        $this->auth();
        $service = Service::factory()->create();

        $this->deleteJson("/api/services/{$service->id}")
             ->assertOk()
             ->assertJsonPath('message', 'Service deleted');

        // If SoftDeletes:
        // $this->assertSoftDeleted('services', ['id' => $service->id]);

        // If hard delete:
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_can_list_services_by_customer(): void
    {
        $this->auth();
        $customer = Customer::factory()->create();
        Service::factory()->count(2)->create(['customer_id' => $customer->id]);

        $this->getJson("/api/customers/{$customer->id}/services")
             ->assertOk()
             ->assertJsonCount(2);
    }
}
