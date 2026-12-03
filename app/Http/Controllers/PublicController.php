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
<<<<<<< HEAD
            ->with(['exporter', 'category'])
            ->latest()
            ->take(6)
=======
            ->with([
                'exporter.documents' => fn ($q) => $q->where('verification_status', 'approved'),
                'category',
            ])
            ->latest()
            ->take(8)
>>>>>>> e97a005 (update penampilan)
            ->get();

        $featuredExporters = Business::query()
            ->approved()
<<<<<<< HEAD
            ->withCount(['products' => fn ($q) => $q->catalogVisible()])
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'exporters' => Business::query()->approved()->count(),
=======
            ->whereHas('products', fn ($q) => $q->catalogVisible())
            ->withCount(['products' => fn ($q) => $q->catalogVisible()])
            ->with([
                'documents' => fn ($q) => $q->where('verification_status', 'approved'),
            ])
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'exporters' => Business::query()->approved()->whereHas('products', fn ($q) => $q->catalogVisible())->count(),
>>>>>>> e97a005 (update penampilan)
            'products' => Product::query()->catalogVisible()->count(),
            'categories' => Category::query()->active()->count(),
            'orders' => Order::query()->count(),
        ];

<<<<<<< HEAD
        return view('public.home', compact('featuredProducts', 'featuredExporters', 'stats'));
=======
        $resolvePort = static function (?Business $business): string {
            if (! $business) {
                return 'Belawan, ID';
            }
            $haystack = strtolower(($business->address ?? '').' '.($business->description ?? ''));
            foreach ([
                'belawan' => 'Belawan, ID',
                'panjang' => 'Panjang, ID',
                'tanjung priok' => 'Tanjung Priok, ID',
                'dumai' => 'Dumai, ID',
                'balikpapan' => 'Balikpapan, ID',
                'palembang' => 'Palembang, ID',
                'tarjun' => 'Tarjun, ID',
                'kuala tanjung' => 'Kuala Tanjung, ID',
            ] as $needle => $label) {
                if (str_contains($haystack, $needle)) {
                    return $label;
                }
            }

            return $business->country === 'Indonesia' ? 'Belawan / Dumai, ID' : ($business->country ?? 'Indonesia');
        };

        $resolveHsCode = static function (Product $product): string {
            $name = strtolower($product->name.' '.($product->category?->name ?? ''));
            if (str_contains($name, 'olein')) {
                return '1511.90.36';
            }
            if (str_contains($name, 'rbd') || str_contains($name, 'refined')) {
                return '1511.90.40';
            }
            if (str_contains($name, 'cpko') || str_contains($name, 'kernel oil')) {
                return '1513.21.10';
            }
            if (str_contains($name, 'kernel') || str_contains($name, 'pk')) {
                return '1207.10.10';
            }

            return '1511.10.00';
        };

        $resolveMonogram = static function (string $name): string {
            $words = preg_split('/\s+/', trim($name)) ?: [];
            $ignored = ['pt', 'cv', 'ud', 'pd', 'tbk', 'tbk.', 'ltd', 'pte', 'inc', 'corp', 'co', 'company'];
            $core = array_values(array_filter($words, fn (string $w) => ! in_array(strtolower(rtrim($w, '.,')), $ignored, true)));
            $source = count($core) >= 1 ? $core : $words;

            if (count($source) >= 2) {
                return strtoupper(substr($source[0], 0, 1).substr($source[1], 0, 1));
            }

            return strtoupper(substr($source[0] ?? 'EX', 0, 2));
        };

        $resolveVerifiedDocs = static function (?Business $business): array {
            if (! $business) {
                return ['NIB', 'SIUP'];
            }
            $docs = $business->documents
                ->pluck('document_type')
                ->filter()
                ->map(fn ($type) => strtoupper((string) $type))
                ->unique()
                ->values()
                ->all();

            if ($business->legal_number && ! in_array('NIB', $docs, true)) {
                array_unshift($docs, 'NIB');
            }
            if (! in_array('SIUP', $docs, true)) {
                $docs[] = 'SIUP';
            }
            $desc = strtolower((string) $business->description);
            if (str_contains($desc, 'rspo') && ! in_array('RSPO', $docs, true)) {
                $docs[] = 'RSPO';
            }
            if (str_contains($desc, 'halal') && ! in_array('HALAL', $docs, true)) {
                $docs[] = 'HALAL';
            }
            if ((str_contains($desc, 'sgs') || str_contains($desc, 'sucofindo')) && ! in_array('COA / SGS', $docs, true)) {
                $docs[] = 'COA / SGS';
            }

            return array_slice($docs, 0, 4);
        };

        $usedImages = [];
        $distinctImagePool = [
            'images/products/crude-palm-oil.jpg',
            'images/products/sumatra-cpo-bulk.jpg',
            'images/products/refined-palm-oil.jpg',
            'images/products/rbd-palm-olein-cp8.jpg',
            'images/products/palm-kernel.jpg',
            'images/products/crushed-palm-kernel.jpg',
        ];

        $catalogRows = $featuredProducts->map(function (Product $product) use ($resolvePort, $resolveHsCode, $resolveVerifiedDocs, &$usedImages, $distinctImagePool): array {
            $specs = collect($product->specifications ?? [])
                ->map(fn ($val, $key) => $key.': '.(is_array($val) ? implode(', ', $val) : $val))
                ->take(3)
                ->values()
                ->all();

            $docs = $resolveVerifiedDocs($product->exporter);
            $imageUrl = $product->image_url;
            if (in_array($imageUrl, $usedImages, true)) {
                foreach ($distinctImagePool as $candidate) {
                    $candidateUrl = asset($candidate);
                    if (! in_array($candidateUrl, $usedImages, true)) {
                        $imageUrl = $candidateUrl;
                        break;
                    }
                }
            }
            $usedImages[] = $imageUrl;

            $docsLabel = implode(', ', $docs);

            return [
                'product' => $product,
                'image_url' => $imageUrl,
                'hs_code' => $resolveHsCode($product),
                'port' => $resolvePort($product->exporter),
                'specs_list' => $specs,
                'verified_docs' => $docs,
                'tooltip' => __('common.docs_checked', ['docs' => $docsLabel]),
                'updated_at' => $product->updated_at ?? now(),
            ];
        });

        $exporterRows = $featuredExporters->map(function (Business $exporter) use ($resolvePort, $resolveMonogram, $resolveVerifiedDocs): array {
            $docs = $resolveVerifiedDocs($exporter);

            return [
                'exporter' => $exporter,
                'monogram' => $resolveMonogram($exporter->business_name),
                'port' => $resolvePort($exporter),
                'verified_docs' => $docs,
                'tooltip' => __('common.docs_checked', ['docs' => implode(', ', $docs)]),
            ];
        });

        $priceBoardRows = $catalogRows->take(5)->map(fn (array $row): array => [
            'name' => $row['product']->name,
            'sku' => $row['product']->sku,
            'hs_code' => $row['hs_code'],
            'port' => $row['port'],
            'price' => (float) $row['product']->price,
            'currency' => $row['product']->currency,
            'unit' => $row['product']->price_unit,
            'moq' => (float) $row['product']->moq,
            'updated_at' => $row['updated_at'],
            'url' => route('products.show', $row['product']),
        ])->values();

        return view('public.home', compact(
            'featuredProducts',
            'featuredExporters',
            'stats',
            'catalogRows',
            'exporterRows',
            'priceBoardRows'
        ));
>>>>>>> e97a005 (update penampilan)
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

<<<<<<< HEAD
        return back()->with('success', 'Pesan Anda telah tersimpan dan diteruskan kepada tim PalmTrade.');
=======
        return back()->with('success', __('public.contact_saved'));
>>>>>>> e97a005 (update penampilan)
    }
}
