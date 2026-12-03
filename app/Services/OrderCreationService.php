<?php

namespace App\Services;

use App\Models\Inquiry;
use App\Models\Negotiation;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderCreationService
{
    /**
     * Atomically accept a negotiation offer and create the corresponding Order + Invoice.
     * Prevents duplicate orders from the same inquiry using pessimistic locking and unique DB constraints.
     */
    public function acceptNegotiationAndCreateOrder(Inquiry $inquiry, Negotiation $negotiation, int $actorUserId): Order
    {
        return DB::transaction(function () use ($inquiry, $negotiation, $actorUserId): Order {
            $lockedInquiry = Inquiry::query()->lockForUpdate()->findOrFail($inquiry->id);
            $lockedNegotiation = Negotiation::query()->lockForUpdate()->findOrFail($negotiation->id);

            if ($lockedNegotiation->inquiry_id !== $lockedInquiry->id) {
                abort(404);
            }

            if ($lockedInquiry->order()->exists() || $lockedNegotiation->status !== 'sent') {
                abort(409, 'This quotation offer has already been processed.');
            }

            if ($lockedNegotiation->isExpired()) {
                $lockedNegotiation->update(['status' => 'expired']);
                abort(422, 'This quotation offer has expired.');
            }

            $lockedNegotiation->update(['status' => 'accepted']);
            $lockedInquiry->update(['status' => 'accepted']);

            $agreedPrice = round((float) $lockedNegotiation->proposed_price, 2);
            $quantity = round((float) $lockedNegotiation->proposed_quantity, 2);
            $totalPrice = round($agreedPrice * $quantity, 2);

            $order = Order::query()->create([
                'inquiry_id' => $lockedInquiry->id,
                'negotiation_id' => $lockedNegotiation->id,
                'buyer_id' => $lockedInquiry->buyer_id,
                'exporter_id' => $lockedInquiry->exporter_id,
                'product_id' => $lockedInquiry->product_id,
                'quantity' => $quantity,
                'unit' => $lockedInquiry->unit,
                'agreed_price' => $agreedPrice,
                'total_price' => $totalPrice,
                'currency' => $lockedNegotiation->currency,
                'trade_terms' => $lockedNegotiation->trade_terms,
                'payment_terms' => $lockedNegotiation->payment_terms,
                'destination_country' => $lockedInquiry->destination_country,
                'destination_port' => $lockedInquiry->destination_port,
                'status' => 'pending_payment',
            ]);

            ActivityLogger::log(
                'order.created',
                "Order {$order->order_number} & Invoice {$order->invoice_number} created from Inquiry {$lockedInquiry->inquiry_number}.",
                $order,
                [
                    'agreed_price' => $agreedPrice,
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'currency' => $order->currency,
                ],
                $actorUserId,
            );

            return $order;
        });
    }
}
