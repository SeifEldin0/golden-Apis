<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;

class CustomerService
{
    public function findOrCreate(
        string $name,
        string $phone,
        ?User $user = null
    ): Customer {

        if ($user) {
            $customer = Customer::query()
                ->where('user_id', $user->id)
                ->orWhere('phone', $phone)
                ->first();

            if (! $customer) {
                $customer = new Customer();
            }

            $customer->name = $name;
            $customer->phone = $phone;
            $customer->user_id = $user->id;
            $customer->save();

            return $customer;
        }

        return Customer::firstOrCreate(
            [
                'phone' => $phone
            ],
            [
                'name' => $name
            ]
        );
    }
}