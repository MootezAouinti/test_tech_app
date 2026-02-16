<?php

namespace App\Repositories;

use App\Models\Service;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ServiceRepository implements ServiceRepositoryInterface
{
    public function create(array $data): Service {
        return Service::create($data);
    }

    public function find(int $id): ?Service {
        return Service::with('customer')->find($id);
    }

    public function update(Service $service, array $data): Service {
        $service->update($data);
        return $service->fresh('customer');
    }

    public function delete(Service $service): void {
        $service->forceDelete();
    }

    public function all(): Collection {
        return Service::with('customer')->orderByDesc('id')->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator {
        return Service::with('customer')->orderByDesc('id')->paginate($perPage);
    }

    public function byCustomer(int $customerId): Collection {
        return Service::where('customer_id', $customerId)->orderByDesc('id')->get();
    }
}
