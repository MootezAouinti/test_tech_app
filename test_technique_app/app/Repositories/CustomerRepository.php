<?php

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function create(array $data): Customer {
        return Customer::create($data);
    }

    public function find(int $id): ?Customer {
        return Customer::with('services')->find($id);
    }

    public function update(Customer $customer, array $data): Customer {
        $customer->update($data);
        return $customer->fresh('services');
    }

    public function delete(Customer $customer): void {
        $customer->forceDelete();
    }

    public function all(): Collection {
        return Customer::withCount('services')->orderByDesc('id')->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator {
        return Customer::withCount('services')->orderByDesc('id')->paginate($perPage);
    }
}
