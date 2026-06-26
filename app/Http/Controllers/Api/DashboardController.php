<?php

namespace App\Http\Controllers\Api;

use App\Services\DashboardService;
use App\Http\Controllers\ApiController;

class DashboardController extends ApiController
{
    public function __construct(
        private readonly DashboardService $service
    ) {}

    public function stats()
    {
        return $this->success(
            $this->service->stats()
        );
    }
}