<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Reservation;

class DashboardService
{
    public function stats(): array
    {
        return [

            'products' =>
                Product::count(),

            'categories' =>
                Category::count(),

            'customers' =>
                Customer::count(),

            'reservations' =>
                Reservation::count(),

            'reviews' =>
                Review::count(),

            'orders' =>
                Order::count(),

            'revenue' =>
                Order::where(
                    'status',
                    'delivered'
                )->sum('total_price'),
        ];
    }
}