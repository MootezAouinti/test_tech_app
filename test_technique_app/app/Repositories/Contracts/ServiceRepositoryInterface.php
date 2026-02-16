<?php

namespace App\Repositories\Contracts;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ServiceRepositoryInterface
{
    public function create(array $data): Service;
    public function find(int $id): ?Service;
    public function update(Service $service, array $data): Service;
    public function delete(Service $service): void;
    public function all(): Collection;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function byCustomer(int $customerId): Collection;
}
