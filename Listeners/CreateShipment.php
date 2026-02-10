<?php

namespace Modules\Ecommerce\Listeners;

use App\Models\Address;
use App\Models\Shipment;
use Modules\Ecommerce\Events\OrderCompleted;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CreateShipment
{
    public function handle(OrderCompleted $event): void
    {
        $order = $event->order;

        Log::info('Creating shipment for order', [
            'order_id' => $order->id
        ]);

        try {
            $payment = $order->payment;

            if (!$payment) {
                Log::warning('Payment not found for order', [
                    'order_id' => $order->id
                ]);
                return;
            }

            if ($order->shipment) {
                Log::info('Shipment already exists for order', [
                    'order_id' => $order->id,
                    'shipment_id' => $order->shipment->id
                ]);
                return;
            }

            $shippingMethodId = $payment->metadata['shipping_method_id'] ?? null;

            if (!$shippingMethodId) {
                Log::warning('Shipping method ID not found in payment metadata', [
                    'order_id' => $order->id,
                    'payment_id' => $payment->id
                ]);
                return;
            }

            $shippingAddress = $payment->shipping_address;

            if (!$shippingAddress) {
                Log::warning('Shipping address not found in payment', [
                    'order_id' => $order->id,
                    'payment_id' => $payment->id
                ]);
                return;
            }

            DB::transaction(function () use ($order, $payment, $shippingAddress, $shippingMethodId) {

                $address = $this->createOrFindAddress($order->user_id, $shippingAddress);

                $trackingNumber = Shipment::generateTrackingNumber();

                Shipment::create([
                    'order_id' => $order->id,
                    'address_id' => $address->id,
                    'shipping_method_id' => $shippingMethodId,
                    'status' => 'pending',
                    'tracking_number' => $trackingNumber,
                ]);
            });

        } catch (\Exception $e) {
            Log::error('Failed to create shipment', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

        }
    }

    protected function createOrFindAddress(int $userId, array $shippingAddress): Address
    {
        $addressLine = trim(($shippingAddress['line1'] ?? '') . ' ' . ($shippingAddress['line2'] ?? ''));

        $existingAddress = Address::where('user_id', $userId)
            ->where('full_name', $shippingAddress['name'] ?? '')
            ->where('address', $addressLine)
            ->where('postal_code', $shippingAddress['postal_code'] ?? '')
            ->where('city', $shippingAddress['city'] ?? '')
            ->first();

        if ($existingAddress) {
            return $existingAddress;
        }

        return Address::create([
            'user_id' => $userId,
            'full_name' => $shippingAddress['name'] ?? '',
            'address' => $addressLine,
            'city' => $shippingAddress['city'] ?? '',
            'postal_code' => $shippingAddress['postal_code'] ?? '',
            'country' => $shippingAddress['country'] ?? '',
            'phone' => $shippingAddress['phone'] ?? '',
        ]);
    }
}
