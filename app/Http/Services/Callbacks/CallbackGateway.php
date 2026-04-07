<?php
namespace App\Http\Services\Callbacks;

use Illuminate\Http\JsonResponse;

interface CallbackGateway
{
    public function changeStatus(array $payment): JsonResponse;
}
