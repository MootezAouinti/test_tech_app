<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CustomerApiTest extends TestCase
{
    use RefreshDatabase;

    private function auth(): void
    {
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_index_requires_auth(): void
    {
        $this->getJson('/api/customers')->assertUnauthorized();
    }

    public function test_can_list_customers(): void
    {
        $this->auth();
        Customer::factory()->count(3)->create();

        $this->getJson('/api/customers?per_page=2')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_store_validates_input(): void
    {
        $this->auth();
        $this->postJson('/api/customers', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name','email']);
    }

    public function test_can_create_customer(): void
    {
        $this->auth();

        $payload = [
            'name' => 'Acme',
            'email' => 'acme@example.com',
            'phone' => '+21600000000',
            'address' => 'Tunis',
        ];

        $this->postJson('/api/customers', $payload)
            ->assertCreated()
            ->assertJsonPath('name', 'Acme')
            ->assertJsonPath('email', 'acme@example.com');

        $this->assertDatabaseHas('customers', ['email' => 'acme@example.com']);
    }

    public function test_can_show_customer(): void
    {
        $this->auth();
        $customer = Customer::factory()->create();

        $this->getJson("/api/customers/{$customer->id}")
            ->assertOk()
            ->assertJsonPath('id', $customer->id);
    }

    public function test_can_update_customer(): void
    {
        $this->auth();
        $customer = Customer::factory()->create(['email' => 'old@example.com']);

        $this->putJson("/api/customers/{$customer->id}", [
            'email' => 'new@example.com',
        ])->assertOk()
          ->assertJsonPath('email', 'new@example.com');

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'email' => 'new@example.com']);
    }

    public function test_can_delete_customer(): void
    {
        $this->auth();
        $customer = Customer::factory()->create();

        $this->deleteJson("/api/customers/{$customer->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Customer deleted');

        // If SoftDeletes:
        // $this->assertSoftDeleted('customers', ['id' => $customer->id]);

        // If hard delete:
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }
}
