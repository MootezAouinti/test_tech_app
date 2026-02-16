<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\ServiceRepositoryInterface;

class ServiceService
{
    public function __construct(private ServiceRepositoryInterface $services) {}

    public function create(array $data): Service {
        return DB::transaction(fn () => $this->services->create($data));
    }

    public function update(int $id, array $data): ?Service {
        return DB::transaction(function () use ($id, $data) {
            $service = $this->services->find($id);
            if (!$service) return null;
            return $this->services->update($service, $data);
        });
    }

    public function delete(int $id): bool {
        return DB::transaction(function () use ($id) {
            $service = $this->services->find($id);
            if (!$service) return false;
            $this->services->delete($service);
            return true;
        });
    }
}
