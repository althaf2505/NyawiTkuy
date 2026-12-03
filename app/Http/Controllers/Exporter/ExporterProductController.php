<?php

namespace App\Http\Controllers\Exporter;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExporterProductController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->user()->business()->firstOrFail();

        $products = $business->products()
            ->with(['category', 'documents'])
            ->latest()
            ->paginate(10);

        return view('exporter.products.index', compact('business', 'products'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $business = $request->user()->business()->firstOrFail();

        if (! $business->isApproved()) {
            return redirect()->route('exporter.products.index')
<<<<<<< HEAD
                ->with('error', 'Perusahaan Anda harus disetujui Admin terlebih dahulu sebelum mengajukan produk baru.');
=======
                ->with('error', __('exporter.unverified_block'));
>>>>>>> e97a005 (update penampilan)
        }

        $categories = Category::query()->active()->orderBy('name')->get();

        return view('exporter.products.create', compact('business', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $business = $request->user()->business()->firstOrFail();

        if (! $business->isApproved()) {
            abort(403, 'Unverified exporter companies cannot publish products.');
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'description' => ['required', 'string', 'max:5000'],
            'origin_country' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'price_unit' => ['required', 'string', 'max:30'],
            'moq' => ['required', 'numeric', 'min:0.01'],
            'production_capacity' => ['nullable', 'numeric', 'min:0'],
            'packaging' => ['nullable', 'string', 'max:255'],
            'target_countries' => ['nullable', 'string', 'max:1000'],
            'specifications_text' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'product_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'product_document_type' => ['nullable', 'string', 'max:100'],
            'product_document_title' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $specifications = $this->parseSpecifications($validated['specifications_text'] ?? '');

        $product = Product::query()->create([
            'exporter_id' => $business->id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'sku' => strtoupper($validated['sku']),
            'description' => $validated['description'],
            'specifications' => $specifications ?: null,
            'image' => $imagePath,
            'origin_country' => $validated['origin_country'],
            'price' => $validated['price'],
            'currency' => strtoupper($validated['currency']),
            'price_unit' => $validated['price_unit'],
            'moq' => $validated['moq'],
            'production_capacity' => $validated['production_capacity'] ?? null,
            'packaging' => $validated['packaging'] ?? null,
            'target_countries' => $validated['target_countries'] ?? null,
            'verification_status' => 'pending',
            'status' => 'pending',
        ]);

        if ($request->hasFile('product_document')) {
            $docFile = $request->file('product_document');
            $docPath = $docFile->store('documents/products', 'private');
            Document::query()->create([
                'product_id' => $product->id,
                'uploaded_by' => $request->user()->id,
                'title' => $validated['product_document_title'] ?: ($product->name.' Specification / COA'),
                'document_type' => $validated['product_document_type'] ?: 'COA',
                'file_path' => $docPath,
                'file_size' => $docFile->getSize(),
                'is_public' => true,
                'verification_status' => 'pending',
            ]);
        }

        ActivityLogger::log('product.submitted', "Exporter {$business->business_name} submitted product {$product->name} ({$product->sku}) for approval.", $product);

        return redirect()->route('exporter.products.index')
<<<<<<< HEAD
            ->with('success', 'Produk berhasil diajukan dan menunggu persetujuan Admin sebelum tampil di katalog.');
=======
            ->with('success', __('product.created_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    public function edit(Request $request, Product $product): View
    {
        Gate::authorize('update', $product);

        $business = $request->user()->business()->firstOrFail();
        $categories = Category::query()->active()->orderBy('name')->get();
        $product->load('documents');

        return view('exporter.products.edit', compact('business', 'product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($product->id)],
            'description' => ['required', 'string', 'max:5000'],
            'origin_country' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'price_unit' => ['required', 'string', 'max:30'],
            'moq' => ['required', 'numeric', 'min:0.01'],
            'production_capacity' => ['nullable', 'numeric', 'min:0'],
            'packaging' => ['nullable', 'string', 'max:255'],
            'target_countries' => ['nullable', 'string', 'max:1000'],
            'specifications_text' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'resubmit' => ['sometimes', 'boolean'],
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($imagePath && ! str_starts_with($imagePath, 'http') && ! str_starts_with($imagePath, 'images/')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $specifications = $this->parseSpecifications($validated['specifications_text'] ?? '');

        $needsModeration = $product->verification_status === 'rejected'
            || $request->boolean('resubmit')
<<<<<<< HEAD
<<<<<<< HEAD
=======
            || $product->category_id !== (int) $validated['category_id']
>>>>>>> 5b37df9 (Perbaikan)
=======
            || $product->category_id !== (int) $validated['category_id']
>>>>>>> e97a005 (update penampilan)
            || $product->name !== $validated['name']
            || $product->description !== $validated['description'];

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'sku' => strtoupper($validated['sku']),
            'description' => $validated['description'],
            'specifications' => $specifications ?: $product->specifications,
            'image' => $imagePath,
            'origin_country' => $validated['origin_country'],
            'price' => $validated['price'],
            'currency' => strtoupper($validated['currency']),
            'price_unit' => $validated['price_unit'],
            'moq' => $validated['moq'],
            'production_capacity' => $validated['production_capacity'] ?? null,
            'packaging' => $validated['packaging'] ?? null,
            'target_countries' => $validated['target_countries'] ?? null,
            'verification_status' => $needsModeration ? 'pending' : $product->verification_status,
            'status' => $needsModeration ? 'pending' : $product->status,
            'rejection_reason' => $needsModeration ? null : $product->rejection_reason,
        ]);

        ActivityLogger::log('product.updated', "Exporter updated product {$product->name} ({$product->sku}).", $product);

        return redirect()->route('exporter.products.index')
            ->with('success', $needsModeration
<<<<<<< HEAD
                ? 'Produk diperbarui dan dikirim ulang untuk moderasi Admin.'
                : 'Harga, MOQ, dan detail produk berhasil diperbarui.');
=======
                ? __('product.updated_remoderate_flash')
                : __('product.updated_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        if ($product->verification_status !== 'approved') {
<<<<<<< HEAD
            return back()->withErrors(['status' => 'Hanya produk yang sudah disetujui Admin yang dapat diaktifkan/nonaktifkan.']);
=======
            return back()->withErrors(['status' => __('errors.unauthorized')]);
>>>>>>> e97a005 (update penampilan)
        }

        $newStatus = $product->status === 'approved' ? 'inactive' : 'approved';
        $product->update(['status' => $newStatus]);

<<<<<<< HEAD
        return back()->with('success', $newStatus === 'approved' ? 'Produk kembali aktif di katalog.' : 'Produk dinonaktifkan dari katalog publik.');
=======
        return back()->with('success', $newStatus === 'approved' ? __('product.toggled_on') : __('product.toggled_off'));
>>>>>>> e97a005 (update penampilan)
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

<<<<<<< HEAD
<<<<<<< HEAD
=======
        $product->documents()->delete();
>>>>>>> 5b37df9 (Perbaikan)
        $product->update(['status' => 'inactive']);
        $product->delete();

        return redirect()->route('exporter.products.index')->with('success', 'Produk berhasil dihapus.');
=======
        $product->documents()->delete();
        $product->update(['status' => 'inactive']);
        $product->delete();

        return redirect()->route('exporter.products.index')->with('success', __('product.deleted_flash'));
>>>>>>> e97a005 (update penampilan)
    }

    private function parseSpecifications(string $text): array
    {
        $specs = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($text)) as $line) {
            if (! str_contains($line, ':')) {
                continue;
            }
            [$key, $value] = explode(':', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if ($key !== '' && $value !== '') {
                $specs[$key] = $value;
            }
        }

        return $specs;
    }
}
