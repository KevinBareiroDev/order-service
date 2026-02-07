<?php

namespace App\Services;

use App\Jobs\ProcessOrder;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository
    ) {}

    public function getAllOrders(): Collection
    {
        return $this->orderRepository->all();
    }

    public function getOrderById(int $id): ?Order
    {
        return $this->orderRepository->findById($id);
    }

    public function createOrder(array $data): Order
    {
        $order = $this->orderRepository->create([
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'product_name' => $data['product_name'],
            'total_amount' => $data['total_amount'],
            'status' => 'pending',
        ]);

        ProcessOrder::dispatch($order->id);

        return $order;
    }
}
