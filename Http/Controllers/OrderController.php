<?php

namespace Modules\Ecommerce\Http\Controllers;

use App\Models\Order;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    protected $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->orders()->with(['items.product:id,name,slug,image']);

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('dateRange') && $request->dateRange !== '') {
            $dateRanges = [
                'last_30_days' => now()->subDays(30),
                'last_3_months' => now()->subMonths(3),
                'last_6_months' => now()->subMonths(6),
                'last_year' => now()->subYear(),
            ];

            if (isset($dateRanges[$request->dateRange])) {
                $query->where('created_at', '>=', $dateRanges[$request->dateRange]);
            }
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        $query->orderBy('created_at', 'desc');

        $orders = $query->paginate(5)->withQueryString()->through(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
                'total' => number_format($order->total, 2, '.', ''),
                'status' => $order->status,
                'address' => $order->address,
                'created_at' => $order->created_at->toISOString(),
                'items_count' => $order->items->count(),
                'items' => $order->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'quantity' => $item->quantity,
                        'price' => number_format($item->price, 2, '.', ''),
                        'subtotal' => number_format((float)($item->subtotal ?? ($item->price * $item->quantity)), 2, '.', ''),
                        'product' => [
                            'id' => $item->product->id ?? null,
                            'name' => $item->product->name ?? 'Producto eliminado',
                            'image' => $item->product->image ?? null,
                        ]
                    ];
                }),
                'shipment' => $order->shipment ? [
                    'id' => $order->shipment->id,
                    'shipping_method' => $order->shipment->shippingMethod->name ?? null,
                    'status' => $order->shipment->status ?? null,
                    'tracking_number' => $order->shipment->tracking_number ?? null,
                ] : null,
            ];
        });

        return response()->json([
            'orders' => $orders,
            'success' => true
        ], 200);
    }

    public function show($id)
    {
        $user = Auth::user();
        $order = Order::with([
            'items.product:id,name,image,price',
            'payment',
            'shipment',
            'invoice'
        ])->where('id', $id)
          ->where('user_id', $user->id)
          ->firstOrFail();

        $formattedOrder = [
            'id' => $order->id,
            'order_number' => '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
            'total' => number_format($order->total, 2, '.', ''),
            'status' => $order->status,
            'address' => $order->address,
            'created_at' => $order->created_at->toISOString(),
            'items' => $order->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'price' => number_format($item->price, 2, '.', ''),
                    'subtotal' => number_format((float)($item->subtotal ?? ($item->price * $item->quantity)), 2, '.', ''),
                    'product' => [
                        'id' => $item->product_id ?? null,
                        'name' => $item->product->name ?? 'Producto eliminado',
                        'image' => $item->product->image ?? null,
                    ]
                ];
            }),
            'shipment' => $order->shipment ? [
                'id' => $order->shipment->id,
                'shipping_method' => $order->shipment->shippingMethod->name ?? null,
                'tracking_number' => $order->shipment->tracking_number ?? null,
                'status' => $order->shipment->status ?? null,
            ] : null,
        ];

        return response()->json([
            'order' => $formattedOrder,
            'success' => true
        ]);
    }

    /**
     * Download invoice for an order
     */
    public function invoice($id)
    {
        try {
            $user = Auth::user();
            $order = Order::with('invoice')->where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $invoice = $this->invoiceService->generateInvoice($order);

            if (!$invoice->pdf_path) {
                return response()->json([
                    'error' => 'Invoice PDF could not be generated'
                ], 500);
            }

            $filePath = storage_path('app/private/' . $invoice->pdf_path);

            if (!file_exists($filePath)) {
                return response()->json([
                    'error' => 'Invoice PDF file not found'
                ], 404);
            }

            return response()->download($filePath, $invoice->invoice_number . '-' . $invoice->locale . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('ecommerce::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
