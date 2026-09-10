<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GHNWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('GHN Webhook received', $request->all());

        $orderCode = $request->input('OrderCode') ?? $request->input('order_code');
        $status    = $request->input('Status') ?? $request->input('status');

        if ($orderCode) {
            $order = Order::where('ghn_order_code', $orderCode)->first();
            if ($order && $status) {
                $order->update([
                    'shipping_status' => strtolower((string) $status),
                ]);
            }
        }

        return response()->json(['message' => 'GHN Webhook processed']);
    }
}
