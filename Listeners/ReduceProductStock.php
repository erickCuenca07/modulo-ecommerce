<?php

namespace Modules\Ecommerce\Listeners;

use App\Services\StockService;
use Modules\Ecommerce\Events\OrderCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ReduceProductStock
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function handle(OrderCompleted $event): void
    {
        $order = $event->order;

        Log::info('Reducing product stock for order', [
            'order_id' => $order->id
        ]);

        try {

            $result = $this->stockService->reduceStockForOrder($order, true);

            Log::info('Product stock reduced successfully', [
                'order_id' => $order->id,
                'has_partial_stock' => $result['has_partial_stock'] ?? false,
                'result' => $result
            ]);

            if ($result['has_partial_stock'] ?? false) {
                event(new \Modules\Ecommerce\Events\OrderPartialStock(
                    $order,
                    $result['partial_items'] ?? []
                ));
            }
        } catch (\Exception $e) {
            Log::error('Failed to reduce product stock', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-lanzar la excepción para que se propague
            // Esto permitirá que otros listeners sepan que hubo un error
            throw $e;
        }
    }
}



