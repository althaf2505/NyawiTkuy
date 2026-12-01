<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicController extends Controller
{
    public function home(): View
    {
        $featuredProducts = Product::query()
            ->catalogVisible()
            ->with(['exporter', 'category'])
            ->latest()
            ->take(6)
            ->get();

        $featuredExporters = Business::query()
            ->approved()
            ->withCount(['products' => fn ($q) => $q->catalogVisible()])
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'exporters' => Business::query()->approved()->count(),
            'products' => Product::query()->catalogVisible()->count(),
            'categories' => Category::query()->active()->count(),
            'orders' => Order::query()->count(),
        ];

        return view('public.home', compact('featuredProducts', 'featuredExporters', 'stats'));
    }

    public function products(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categorySlug = trim((string) $request->query('category'));
        $exporterId = $request->query('exporter');
        $origin = trim((string) $request->query('origin'));
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $sort = $request->query('sort', 'newest');

        $products = Product::query()
            ->catalogVisible()
            ->with(['exporter', 'category'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'ilike', "%{$search}%")
                        ->orWhere('sku', 'ilike', "%{$search}%")
                        ->orWhere('description', 'ilike', "%{$search}%")
                        ->orWhereHas('exporter', fn ($q) => $q->where('business_name', 'ilike', "%{$search}%"));
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug)->orWhere('name', $categorySlug));
            })
            ->when($exporterId, fn ($query) => $query->where('exporter_id', $exporterId))
            ->when($origin !== '', fn ($query) => $query->where('origin_country', $origin))
            ->when(is_numeric($minPrice), fn ($query) => $query->where('price', '>=', (float) $minPrice))
            ->when(is_numeric($maxPrice), fn ($query) => $query->where('price', '<=', (float) $maxPrice))
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($sort === 'newest', fn ($query) => $query->latest())
            ->paginate(9)
            ->withQueryString();

        return view('public.products', [
            'products' => $products,
            'categories' => Category::query()->active()->orderBy('name')->get(),
            'exporters' => Business::query()->approved()->orderBy('business_name')->get(),
            'origins' => Product::query()->catalogVisible()->select('origin_country')->distinct()->orderBy('origin_country')->pluck('origin_country'),
            'filters' => [
                'search' => $search,
                'category' => $categorySlug,
                'exporter' => $exporterId,
                'origin' => $origin,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort' => $sort,
            ],
        ]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->isCatalogVisible(), 404);

        $product->load([
            'exporter',
            'category',
            'documents' => fn ($q) => $q->where('verification_status', 'approved')->where('is_public', true),
        ]);

        $relatedProducts = Product::query()
            ->catalogVisible()
            ->with(['exporter', 'category'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->take(3)
            ->get();

        return view('public.product', compact('product', 'relatedProducts'));
    }

    public function exporters(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $country = trim((string) $request->query('country'));

        $exporters = Business::query()
            ->approved()
            ->withCount(['products' => fn ($q) => $q->catalogVisible()])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('business_name', 'ilike', "%{$search}%")
                        ->orWhere('description', 'ilike', "%{$search}%")
                        ->orWhere('business_type', 'ilike', "%{$search}%");
                });
            })
            ->when($country !== '', fn ($query) => $query->where('country', $country))
            ->orderBy('business_name')
            ->paginate(9)
            ->withQueryString();

        $countries = Business::query()->approved()->select('country')->distinct()->orderBy('country')->pluck('country');

        return view('public.exporters', compact('exporters', 'countries', 'search', 'country'));
    }

    public function exporter(Business $business): View
    {
        abort_unless($business->isApproved(), 404);

        $business->load([
            'documents' => fn ($q) => $q->where('verification_status', 'approved')->where('is_public', true),
        ]);

        $products = Product::query()
            ->catalogVisible()
            ->with('category')
            ->where('exporter_id', $business->id)
            ->latest()
            ->get();

        return view('public.exporter-profile', compact('business', 'products'));
    }

    public function downloadPublicDocument(Document $document): StreamedResponse
    {
        abort_unless(
            $document->is_public && $document->verification_status === 'approved',
            404
        );

        if ($document->product_id) {
            abort_unless($document->product && $document->product->isCatalogVisible(), 404);
        } elseif ($document->business_id) {
            abort_unless($document->business && $document->business->isApproved(), 404);
        }

        $disk = Storage::disk('private')->exists($document->file_path) ? 'private' : 'public';
        abort_unless(Storage::disk($disk)->exists($document->file_path), 404);

        return Storage::disk($disk)->download(
            $document->file_path,
            $document->title.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::query()->create($validated);

        return back()->with('success', 'Pesan Anda telah tersimpan dan diteruskan kepada tim PalmTrade.');
    }
}
