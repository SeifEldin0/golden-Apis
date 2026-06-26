<?php

namespace App\Repositories\Eloquent;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;

class CustomerRepository
    implements CustomerRepositoryInterface
{
    public function paginate(
        int $perPage = 10
    ) {
        return Customer::query()
            ->latest()
            ->paginate($perPage);
    }

    public function create(
        array $data
    ): Customer {

        return Customer::create($data);
    }

    public function findByPhone(
        string $phone
    ): ?Customer {

        return Customer::query()->where(
            'phone',
            $phone
        )->first();
    }
}