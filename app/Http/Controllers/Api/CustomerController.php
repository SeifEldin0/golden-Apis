<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;


class CustomerController extends ApiController
{
    public function __construct(
        private readonly CustomerRepositoryInterface $repository
    ) {}

    public function index()
    {
        return $this->success(
            CustomerResource::collection(
                $this->repository
                    ->paginate()
            )
        );
    }

    public function store(
        StoreCustomerRequest $request
    ) {
        $customer =
            $this->repository->create(
                $request->validated()
            );

        return $this->success(
            new CustomerResource(
                $customer
            ),
            'Customer created successfully',
            201
        );
    }

    public function show(
        Customer $customer
    ) {
        return $this->success(
            new CustomerResource($customer),
            'Customer fetched successfully'
        );
    }

    public function search(
        string $phone
    ) {
        $customer =
            $this->repository
            ->findByPhone($phone);

        if (!$customer) {

            return $this->error(
                'Customer not found',
                null,
                404
            );
        }

        return $this->success(
            new CustomerResource(
                $customer
            )
        );
    }


}
