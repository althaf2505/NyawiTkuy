<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Negotiation;
use App\Models\Product;
use App\Services\ActivityLogger;
use App\Services\OrderCreationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BuyerInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $inquiries = Inquiry::query()
            ->where('buyer_id', $request->user()->id)
            ->with(['exporter', 'product', 'latestNegotiation', 'order'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('inquiry_number', 'ilike', "%{$search}%")
                        ->orWhere('destination_country', 'ilike', "%{$search}%")
                        ->orWhereHas('exporter', fn ($eq) => $eq->where('business_name', 'ilike', "%{$search}%"))
                        ->orWhereHas('product', fn ($pq) => $pq->where('name', 'ilike', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('buyer.inquiries.index', compact('inquiries', 'status', 'search'));
    }

    public function quotations(Request $request): View
    {
        $inquiries = Inquiry::query()
            ->where('buyer_id', $request->user()->id)
            ->whereHas('negotiations')
            ->with(['exporter', 'product', 'latestNegotiation', 'order'])
            ->latest()
            ->paginate(10);

        return view('buyer.inquiries.quotations', compact('inquiries'));
    }

    public function create(Request $request): View
    {
        $selectedProduct = null;
        if ($request->filled('product_id')) {
            $selectedProduct = Product::query()
                ->catalogVisible()
                ->with(['exporter', 'category'])
                ->find($request->query('product_id'));
        }

        $exporterId = $request->query('exporter_id');
        $products = Product::query()
            ->catalogVisible()
            ->with(['exporter', 'category'])
            ->when($exporterId, fn ($q) => $q->where('exporter_id', $exporterId))
            ->orderBy('name')
            ->get();

        return view('buyer.inquiries.create', compact('products', 'selectedProduct', 'exporterId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'destination_country' => ['required', 'string', 'max:100'],
            'destination_port' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        // Load only catalog-visible product; exporter_id is derived strictly from the product
        // so inquiries are never misrouted or merged across exporters.
        $product = Product::query()
            ->catalogVisible()
            ->with('exporter')
            ->findOrFail($validated['product_id']);

        if ((float) $validated['quantity'] < (float) $product->moq) {
            return back()
<<<<<<< HEAD
                ->withErrors(['quantity' => "Minimum order quantity (MOQ) untuk {$product->name} adalah {$product->moq} {$product->price_unit}."])
=======
                ->withErrors(['quantity' => __('rfq.moq_error', ['product' => $product->name, 'moq' => pt_number($product->moq), 'unit' => $product->price_unit])])
>>>>>>> e97a005 (update penampilan)
                ->withInput();
        }

        $inquiry = Inquiry::query()->create([
            'buyer_id' => $request->user()->id,
            'exporter_id' => $product->exporter_id,
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'unit' => $product->price_unit,
            'destination_country' => $validated['destination_country'],
            'destination_port' => $validated['destination_port'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        ActivityLogger::log(
            'inquiry.created',
            "Buyer {$request->user()->company_name} sent Inquiry {$inquiry->inquiry_number} to {$product->exporter->business_name} for {$product->name}.",
            $inquiry
        );

        return redirect()->route('buyer.inquiries.show', $inquiry)
<<<<<<< HEAD
            ->with('success', "Inquiry {$inquiry->inquiry_number} berhasil dikirim langsung kepada {$product->exporter->business_name}.");
=======
            ->with('success', __('rfq.sent_flash', ['number' => $inquiry->inquiry_number, 'exporter' => $product->exporter->business_name]));
>>>>>>> e97a005 (update penampilan)
    }

    public function show(Inquiry $inquiry): View
    {
        Gate::authorize('view', $inquiry);

        $inquiry->load(['exporter', 'product.category', 'negotiations.sender', 'order']);

        return view('buyer.inquiries.show', compact('inquiry'));
    }

    public function respond(
        Request $request,
        Inquiry $inquiry,
        OrderCreationService $orderService
    ): RedirectResponse {
        Gate::authorize('negotiateAsBuyer', $inquiry);

        $validated = $request->validate([
            'action' => ['required', 'in:accept,reject,counter'],
            'negotiation_id' => ['required', 'exists:negotiations,id'],
            'proposed_price' => ['required_if:action,counter', 'nullable', 'numeric', 'min:0.01'],
            'proposed_quantity' => ['required_if:action,counter', 'nullable', 'numeric', 'min:0.01'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        $negotiation = Negotiation::query()
            ->where('inquiry_id', $inquiry->id)
            ->where('id', $validated['negotiation_id'])
            ->firstOrFail();

        if ($negotiation->sender_role !== 'exporter' || $negotiation->status !== 'sent' || $inquiry->order()->exists()) {
<<<<<<< HEAD
            return back()->withErrors(['negotiation' => 'Quotation ini tidak dapat direspons lagi.']);
=======
            return back()->withErrors(['negotiation' => __('rfq.cannot_respond')]);
>>>>>>> e97a005 (update penampilan)
        }

        if ($negotiation->isExpired()) {
            $negotiation->update(['status' => 'expired']);

<<<<<<< HEAD
            return back()->withErrors(['negotiation' => 'Masa berlaku quotation ini telah berakhir.']);
=======
            return back()->withErrors(['negotiation' => __('rfq.expired_error')]);
>>>>>>> e97a005 (update penampilan)
        }

        if ($validated['action'] === 'accept') {
            $order = $orderService->acceptNegotiationAndCreateOrder($inquiry, $negotiation, $request->user()->id);

            return redirect()->route('buyer.orders.show', $order)
<<<<<<< HEAD
                ->with('success', "Quotation disetujui! Order {$order->order_number} & Invoice {$order->invoice_number} telah dibuat.");
=======
                ->with('success', __('rfq.order_created_flash', ['order' => $order->order_number, 'invoice' => $order->invoice_number]));
>>>>>>> e97a005 (update penampilan)
        }

        if ($validated['action'] === 'reject') {
            $negotiation->update(['status' => 'rejected']);
            $inquiry->update(['status' => 'rejected']);

            ActivityLogger::log('negotiation.rejected_by_buyer', "Buyer rejected quotation v{$negotiation->version} for Inquiry {$inquiry->inquiry_number}.", $negotiation);

<<<<<<< HEAD
            return back()->with('success', 'Quotation telah ditolak.');
=======
            return back()->with('success', __('rfq.quotation_rejected'));
>>>>>>> e97a005 (update penampilan)
        }

        DB::transaction(function () use ($inquiry, $negotiation, $validated, $request): void {
            $negotiation->update(['status' => 'countered']);

            $price = round((float) $validated['proposed_price'], 2);
            $qty = round((float) $validated['proposed_quantity'], 2);
            $totalAmount = round($price * $qty, 2);

            $counter = Negotiation::query()->create([
                'inquiry_id' => $inquiry->id,
                'sender_id' => $request->user()->id,
                'sender_role' => 'buyer',
                'version' => $negotiation->version + 1,
                'message' => $validated['message'] ?? 'Counter-offer from buyer',
                'proposed_price' => $price,
                'proposed_quantity' => $qty,
                'total_amount' => $totalAmount,
                'currency' => $negotiation->currency,
                'trade_terms' => $negotiation->trade_terms,
                'payment_terms' => $negotiation->payment_terms,
                'valid_until' => now()->addDays(7),
                'status' => 'sent',
            ]);

            $inquiry->update(['status' => 'negotiating']);

            ActivityLogger::log('negotiation.countered', "Buyer submitted counter-offer v{$counter->version} on Inquiry {$inquiry->inquiry_number}.", $counter);
        });

<<<<<<< HEAD
        return back()->with('success', 'Penawaran negosiasi (counter-offer) berhasil dikirim ke Eksportir.');
=======
        return back()->with('success', __('rfq.counter_sent'));
>>>>>>> e97a005 (update penampilan)
    }
}
