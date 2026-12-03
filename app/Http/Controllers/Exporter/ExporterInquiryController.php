<?php

namespace App\Http\Controllers\Exporter;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Negotiation;
use App\Services\ActivityLogger;
use App\Services\OrderCreationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ExporterInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->user()->business()->firstOrFail();
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));
<<<<<<< HEAD
<<<<<<< HEAD
=======
        $onlyNegotiations = $request->boolean('negotiations');
>>>>>>> 5b37df9 (Perbaikan)
=======
        $onlyNegotiations = $request->boolean('negotiations');
>>>>>>> e97a005 (update penampilan)

        $inquiries = Inquiry::query()
            ->where('exporter_id', $business->id)
            ->with(['buyer', 'product', 'latestNegotiation', 'order'])
<<<<<<< HEAD
<<<<<<< HEAD
=======
=======
>>>>>>> e97a005 (update penampilan)
            ->when($onlyNegotiations, function ($q): void {
                $q->where(function ($sub): void {
                    $sub->whereHas('negotiations')
                        ->orWhereIn('status', ['responded', 'negotiating', 'accepted']);
                });
            })
<<<<<<< HEAD
>>>>>>> 5b37df9 (Perbaikan)
=======
>>>>>>> e97a005 (update penampilan)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('inquiry_number', 'ilike', "%{$search}%")
                        ->orWhere('destination_country', 'ilike', "%{$search}%")
                        ->orWhereHas('buyer', fn ($bq) => $bq->where('company_name', 'ilike', "%{$search}%")->orWhere('name', 'ilike', "%{$search}%"))
                        ->orWhereHas('product', fn ($pq) => $pq->where('name', 'ilike', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

<<<<<<< HEAD
<<<<<<< HEAD
        return view('exporter.inquiries.index', compact('business', 'inquiries', 'status', 'search'));
=======
        return view('exporter.inquiries.index', compact('business', 'inquiries', 'status', 'search', 'onlyNegotiations'));
>>>>>>> 5b37df9 (Perbaikan)
=======
        return view('exporter.inquiries.index', compact('business', 'inquiries', 'status', 'search', 'onlyNegotiations'));
>>>>>>> e97a005 (update penampilan)
    }

    public function show(Request $request, Inquiry $inquiry): View
    {
        Gate::authorize('view', $inquiry);

        $inquiry->load(['buyer', 'exporter', 'product', 'negotiations.sender', 'order']);

        return view('exporter.inquiries.show', compact('inquiry'));
    }

    public function sendQuotation(Request $request, Inquiry $inquiry): RedirectResponse
    {
        Gate::authorize('negotiateAsExporter', $inquiry);

        $validated = $request->validate([
            'proposed_price' => ['required', 'numeric', 'min:0.01'],
            'proposed_quantity' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'trade_terms' => ['required', 'string', 'max:50'],
            'payment_terms' => ['required', 'string', 'max:255'],
            'valid_until' => ['required', 'date', 'after_or_equal:today'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        if (! $inquiry->isOpenForOffer()) {
<<<<<<< HEAD
            return back()->withErrors(['inquiry' => 'Inquiry ini sudah ditutup atau telah menjadi Order.']);
=======
            return back()->withErrors(['inquiry' => __('rfq.closed_error')]);
>>>>>>> e97a005 (update penampilan)
        }

        DB::transaction(function () use ($inquiry, $validated, $request): void {
            $lockedInquiry = Inquiry::query()->lockForUpdate()->findOrFail($inquiry->id);
            abort_unless($lockedInquiry->isOpenForOffer(), 409, 'Inquiry is no longer open for quotation.');

            $lockedInquiry->negotiations()->where('status', 'sent')->update(['status' => 'superseded']);

            $nextVersion = ($lockedInquiry->negotiations()->max('version') ?? 0) + 1;
            $price = round((float) $validated['proposed_price'], 2);
            $qty = round((float) $validated['proposed_quantity'], 2);
            $totalAmount = round($price * $qty, 2);

            $negotiation = Negotiation::query()->create([
                'inquiry_id' => $lockedInquiry->id,
                'sender_id' => $request->user()->id,
                'sender_role' => 'exporter',
                'version' => $nextVersion,
                'message' => $validated['message'] ?? null,
                'proposed_price' => $price,
                'proposed_quantity' => $qty,
                'total_amount' => $totalAmount,
                'currency' => strtoupper($validated['currency']),
                'trade_terms' => $validated['trade_terms'],
                'payment_terms' => $validated['payment_terms'],
                'valid_until' => $validated['valid_until'],
                'status' => 'sent',
            ]);

            $lockedInquiry->update([
                'status' => $nextVersion === 1 ? 'responded' : 'negotiating',
            ]);

            ActivityLogger::log(
                'quotation.sent',
                "Exporter sent quotation v{$nextVersion} for Inquiry {$lockedInquiry->inquiry_number}.",
                $negotiation
            );
        });

<<<<<<< HEAD
        return back()->with('success', 'Quotation resmi berhasil dikirim kepada Buyer.');
=======
        return back()->with('success', __('rfq.quotation_sent'));
>>>>>>> e97a005 (update penampilan)
    }

    public function respondNegotiation(
        Request $request,
        Inquiry $inquiry,
        OrderCreationService $orderService
    ): RedirectResponse {
        Gate::authorize('negotiateAsExporter', $inquiry);

        $validated = $request->validate([
            'action' => ['required', 'in:accept,reject'],
            'negotiation_id' => ['required', 'exists:negotiations,id'],
        ]);

        $negotiation = Negotiation::query()
            ->where('inquiry_id', $inquiry->id)
            ->where('id', $validated['negotiation_id'])
            ->firstOrFail();

        if ($negotiation->sender_role !== 'buyer' || $negotiation->status !== 'sent' || $inquiry->order()->exists()) {
<<<<<<< HEAD
            return back()->withErrors(['negotiation' => 'Penawaran balik ini tidak dapat diproses lagi.']);
=======
            return back()->withErrors(['negotiation' => __('rfq.cannot_respond')]);
>>>>>>> e97a005 (update penampilan)
        }

        if ($validated['action'] === 'accept') {
            $order = $orderService->acceptNegotiationAndCreateOrder($inquiry, $negotiation, $request->user()->id);

            return redirect()->route('exporter.orders.show', $order)
<<<<<<< HEAD
                ->with('success', "Kesepakatan tercapai! Order {$order->order_number} dan Invoice {$order->invoice_number} telah diterbitkan.");
=======
                ->with('success', __('rfq.order_created_flash', ['order' => $order->order_number, 'invoice' => $order->invoice_number]));
>>>>>>> e97a005 (update penampilan)
        }

        $negotiation->update(['status' => 'rejected']);
        $inquiry->update(['status' => 'negotiating']);

        ActivityLogger::log('negotiation.rejected', "Exporter declined buyer counter-offer v{$negotiation->version} on Inquiry {$inquiry->inquiry_number}.", $negotiation);

<<<<<<< HEAD
        return back()->with('success', 'Counter-offer Buyer ditolak. Anda dapat mengirim quotation revisi.');
=======
        return back()->with('success', __('rfq.counter_rejected'));
>>>>>>> e97a005 (update penampilan)
    }

    public function rejectInquiry(Request $request, Inquiry $inquiry): RedirectResponse
    {
        Gate::authorize('negotiateAsExporter', $inquiry);

        if ($inquiry->order()->exists()) {
<<<<<<< HEAD
            return back()->withErrors(['inquiry' => 'Inquiry yang sudah menjadi Order tidak dapat ditolak.']);
=======
            return back()->withErrors(['inquiry' => __('rfq.cannot_reject_ordered')]);
>>>>>>> e97a005 (update penampilan)
        }

        $inquiry->update(['status' => 'rejected']);

        ActivityLogger::log('inquiry.rejected', "Exporter rejected Inquiry {$inquiry->inquiry_number}.", $inquiry);

<<<<<<< HEAD
        return back()->with('success', 'Inquiry ditandai sebagai ditolak.');
=======
        return back()->with('success', __('rfq.inquiry_rejected'));
>>>>>>> e97a005 (update penampilan)
    }
}
