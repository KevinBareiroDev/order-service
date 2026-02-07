<?php

namespace App\Jobs;

use App\Integrations\JsonPlaceholderClient;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessOrder implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $orderId
    ) {}

    public function handle(JsonPlaceholderClient $apiClient): void
    {
        $order = Order::find($this->orderId);

        if (!$order) {
            Log::error('Order not found for processing', ['order_id' => $this->orderId]);
            return;
        }

        if (!$order->isPending()) {
            Log::info('Order already processed', ['order_id' => $this->orderId]);
            return;
        }

        try {
            $randomUserId = $apiClient->getRandomUserId();
            $userData = $apiClient->getUserData($randomUserId);

            if ($userData && isset($userData['username'])) {
                $order->update([
                    'external_username' => $userData['username'],
                    'status' => 'processed',
                ]);

                Log::info('Order processed successfully', [
                    'order_id' => $order->id,
                    'username' => $userData['username'],
                ]);
            } else {
                $order->markAsFailed();

                Log::error('Failed to retrieve user data from API', [
                    'order_id' => $order->id,
                    'user_id' => $randomUserId,
                ]);
            }
        } catch (\Exception $e) {
            $order->markAsFailed();

            Log::error('Exception while processing order', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessOrder job failed', [
            'order_id' => $this->orderId,
            'error' => $exception->getMessage(),
        ]);

        $order = Order::find($this->orderId);
        $order?->markAsFailed();
    }
}
