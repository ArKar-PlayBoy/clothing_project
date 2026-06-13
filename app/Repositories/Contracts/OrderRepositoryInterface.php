<?php

namespace App\Repositories\Contracts;

interface OrderRepositoryInterface
{
    public function getByUser(int $userId);
    public function getById(int $id);
    public function create(array $data);
    public function updateStatus(int $id, string $status);
    public function getByOrderNumber(string $orderNumber);
}
