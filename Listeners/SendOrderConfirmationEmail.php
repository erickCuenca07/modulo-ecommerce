<?php

namespace Modules\Ecommerce\Listeners;

use Modules\Ecommerce\Events\OrderCompleted;
use Modules\Ecommerce\Emails\OrderConfirmationEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Listener para enviar email de confirmación de orden
 *
 * Este listener es ASÍNCRONO (implementa ShouldQueue)
 * porque el envío de emails puede fallar y no debe bloquear el proceso principal
 */
class SendOrderConfirmationEmail implements ShouldQueue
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
    }

    /**
     * Handle the event.
     */
    public function handle(OrderCompleted $event): void
    {
        $order = $event->order;

        Log::info('Sending order confirmation email', [
            'order_id' => $order->id,
            'user_email' => $order->user->email ?? 'N/A'
        ]);

        try {
            if (!$order->user || !$order->user->email) {
                Log::warning('Cannot send order confirmation email: user or email not found', [
                    'order_id' => $order->id
                ]);
                return;
            }

            // Enviar el email de confirmación de orden con factura adjunta
            Mail::to($order->user->email)->send(new OrderConfirmationEmail($order));

            Log::info('Order confirmation email sent successfully', [
                'order_id' => $order->id,
                'user_email' => $order->user->email
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            // Re-lanzar para que el job se reintente
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(OrderCompleted $event, \Throwable $exception): void
    {
        Log::error('SendOrderConfirmationEmail listener failed permanently', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage()
        ]);

        // Aquí puedes:
        // - Notificar al administrador
        // - Enviar alerta
        // - Registrar en un sistema de monitoreo
    }
}



