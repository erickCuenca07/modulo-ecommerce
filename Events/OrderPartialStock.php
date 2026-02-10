<?php

namespace Modules\Ecommerce\Events;

use App\Models\Order;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPartialStock
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Order $order;
    public array $partialItems;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order, array $partialItems)
    {
        $this->order = $order;
        $this->partialItems = $partialItems;
    }
}
