<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\View\View;

class OrderWebController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(): View
    {
        $orders = $this->orderService->getAllOrders();

        return view('orders.index', compact('orders'));
    }
}
