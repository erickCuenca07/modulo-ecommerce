<?php

namespace Modules\Ecommerce\Listeners;

use Modules\Ecommerce\Events\OrderPartialStock;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * Listener para notificar al usuario sobre stock parcial
 *
 * Este listener es ASÍNCRONO porque la notificación no es crítica
 * y no debe bloquear el proceso principal
 */
class NotifyPartialStock implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $timeout = 60;
    public $queue = 'mails';

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderPartialStock $event): void
    {
        $order = $event->order;
        $partialItems = $event->partialItems;

        Log::info('Notifying user about partial stock', [
            'order_id' => $order->id,
            'partial_items_count' => count($partialItems)
        ]);

        try {
            // Aquí podrías:
            // 1. Enviar un email específico sobre stock parcial
            // 2. Enviar una notificación push
            // 3. Crear una notificación en el sistema

            // Por ahora, el email de confirmación ya incluye la información
            // de stock parcial, así que solo logueamos
            Log::info('Partial stock notification processed', [
                'order_id' => $order->id,
                'items' => $partialItems
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to notify about partial stock', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            // No re-lanzar para que no falle el proceso completo
            // El email de confirmación ya incluye la info de stock parcial
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(OrderPartialStock $event, \Throwable $exception): void
    {
        Log::error('NotifyPartialStock listener failed permanently', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage()
        ]);
    }
}
