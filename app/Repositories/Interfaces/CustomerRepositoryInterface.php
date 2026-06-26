<?php

namespace App\Repositories\Interfaces;

use App\Models\Customer;

interface CustomerRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    );

    public function create(
        array $data
    ): Customer;

    public function findByPhone(
        string $phone
    ): ?Customer;
}