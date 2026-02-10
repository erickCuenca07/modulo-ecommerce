<?php

namespace Modules\Ecommerce\Emails;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Contracts\Queue\ShouldQueue;

class OrderConfirmationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->onQueue('mails');
    }

    /**
     * Get the locale for the email
     */
    protected function getLocale(): string
    {
        return $this->order->locale ?? 'es';
    }

    /**
     * Get if order has partial stock
     */
    protected function hasPartialStock(): bool
    {
        return $this->order->has_partial_stock ?? false;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $locale = $this->getLocale();
        $subject = match($locale) {
            'en' => 'Order Confirmation - Order #' . $this->order->id,
            'de' => 'Bestellbestätigung - Bestellung #' . $this->order->id,
            default => 'Confirmación de Pedido - Pedido #' . $this->order->id,
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'ecommerce::emails.order-confirmation',
            with: [
                'order' => $this->order,
                'locale' => $this->getLocale(),
                'hasPartialStock' => $this->hasPartialStock(),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        if ($this->order->invoice) {
            try {
                $invoiceService = app(InvoiceService::class);
                $pdfContent = $invoiceService->getInvoicePdf($this->order->invoice);

                $attachments[] = Attachment::fromData(
                    fn () => $pdfContent,
                    $this->order->invoice->invoice_number . '.pdf'
                )->withMime('application/pdf');
            } catch (\Exception $e) {
                Log::error('Error attaching invoice to email', [
                    'order_id' => $this->order->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $attachments;
    }
}
