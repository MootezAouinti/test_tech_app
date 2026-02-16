<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\CustomerRepositoryInterface;

class CustomerService
{
    public function __construct(private CustomerRepositoryInterface $customers) {}

    public function create(array $data): Customer {
        return DB::transaction(fn () => $this->customers->create($data));
    }

    public function update(int $id, array $data): ?Customer {
        return DB::transaction(function () use ($id, $data) {
            $customer = $this->customers->find($id);
            if (!$customer) return null;
            return $this->customers->update($customer, $data);
        });
    }

    public function delete(int $id): bool {
        return DB::transaction(function () use ($id) {
            $customer = $this->customers->find($id);
            if (!$customer) return false;
            $this->customers->delete($customer);
            return true;
        });
    }
}
