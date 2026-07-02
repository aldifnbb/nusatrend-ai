<?php

namespace App\Services;

use App\Interfaces\Repositories\BusinessProfileRepositoryInterface;
use App\Interfaces\Services\BusinessProfileServiceInterface;
use App\Models\BusinessProfile;

class BusinessProfileService implements BusinessProfileServiceInterface
{
    /**
     * Dependency Injection Repository Interface.
     */
    public function __construct(
        protected BusinessProfileRepositoryInterface $repository
    ) {}

    /**
     * Membuat Business Profile baru.
     */
    public function create(array $data): BusinessProfile
    {
        return $this->repository->create($data);
    }

    /**
     * Mengubah Business Profile.
     */
    public function update(BusinessProfile $businessProfile, array $data): BusinessProfile
    {
        return $this->repository->update($businessProfile, $data);
    }

    /**
     * Mengambil Business Profile berdasarkan User ID.
     */
    public function getByUser(int $userId): ?BusinessProfile
    {
        return $this->repository->findByUser($userId);
    }

    /**
     * Menghapus Business Profile.
     */
    public function delete(BusinessProfile $businessProfile): bool
    {
        return $this->repository->delete($businessProfile);
    }
}
