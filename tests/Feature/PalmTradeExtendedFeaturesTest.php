<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDocument;
use App\Models\Product;
use App\Models\ProductDocument;
use App\Models\Quotation;
use App\Models\QuotationOffer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PalmTradeExtendedFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        Product::query()->create([
            'name' => 'CPO Raw',
            'sku' => 'SKU-CPO-01',
            'category' => 'Crude Palm Oil',
            'description' => 'Raw palm oil',
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 10,
            'origin' => 'Indonesia',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Crude Palm Oil');

        $this->actingAs($admin)->put(route('admin.categories.update'), [
            'old_category' => 'Crude Palm Oil',
            'new_category' => 'Crude Palm Oil Premium',
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['category' => 'Crude Palm Oil Premium']);
    }

    public function test_admin_can_upload_and_delete_product_documents(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $product = Product::query()->create([
            'name' => 'RBD Palm Olein',
            'sku' => 'SKU-RBD-01',
            'category' => 'Refined Palm Oil',
            'description' => 'Refined olein',
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 20,
            'origin' => 'Indonesia',
            'is_active' => true,
        ]);

        $file = UploadedFile::fake()->create('coa_cert.pdf', 150, 'application/pdf');

        $this->actingAs($admin)->post(route('admin.products.documents.store', $product), [
            'title' => 'Certificate of Analysis 2026',
            'document_type' => 'Certificate of Analysis (COA)',
            'file' => $file,
            'is_public' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('product_documents', [
            'product_id' => $product->id,
            'title' => 'Certificate of Analysis 2026',
            'is_public' => true,
        ]);

        $doc = ProductDocument::query()->where('product_id', $product->id)->first();

        // Public download works
        $response = $this->get(route('products.documents.download', $doc));
        $response->assertOk();

        // Admin can delete document
        $this->actingAs($admin)->delete(route('admin.products.documents.destroy', $doc))
            ->assertRedirect();

        $this->assertDatabaseMissing('product_documents', ['id' => $doc->id]);
    }

    public function test_admin_can_upload_order_document_and_buyer_can_download(): void
    {
        Storage::fake('private');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $buyer1 = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $buyer2 = User::factory()->create(['role' => 'buyer', 'is_active' => true]);

        $quotation = Quotation::query()->create([
            'user_id' => $buyer1->id,
            'destination_country' => 'India',
            'status' => 'accepted',
        ]);
        $offer = QuotationOffer::query()->create([
            'quotation_id' => $quotation->id,
            'version' => 1,
            'offered_by' => 'admin',
            'currency' => 'USD',
            'total_amount' => 50000,
            'status' => 'accepted',
        ]);
        $order = Order::query()->create([
            'user_id' => $buyer1->id,
            'quotation_id' => $quotation->id,
            'quotation_offer_id' => $offer->id,
            'total_amount' => 50000,
            'currency' => 'USD',
            'status' => 'processing',
        ]);

        $file = UploadedFile::fake()->create('bill_of_lading.pdf', 300, 'application/pdf');

        // Admin uploads order document
        $this->actingAs($admin)->post(route('admin.orders.documents.store', $order), [
            'title' => 'Original Bill of Lading',
            'document_type' => 'Bill of Lading (B/L)',
            'file' => $file,
        ])->assertRedirect();

        $this->assertDatabaseHas('order_documents', [
            'order_id' => $order->id,
            'title' => 'Original Bill of Lading',
        ]);

        $doc = OrderDocument::query()->where('order_id', $order->id)->first();

        // Buyer 1 (owner) can download
        $this->actingAs($buyer1)->get(route('buyer.orders.documents.download', $doc))
            ->assertOk();

        // Buyer 2 (other) cannot download
        $this->actingAs($buyer2)->get(route('buyer.orders.documents.download', $doc))
            ->assertForbidden();
    }

    public function test_sales_representative_monitoring_areas_are_accessible(): void
    {
        $sales = User::factory()->create(['role' => 'sales_representative', 'is_active' => true]);

        foreach (['rfqs', 'negotiations', 'orders', 'shipments', 'follow-ups'] as $area) {
            $this->actingAs($sales)->get(route('sales.monitoring', $area))
                ->assertOk();
        }
    }

    public function test_admin_and_sales_can_update_their_profiles(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'Admin Managing Director',
            'company_name' => 'PT PalmTrade Utama',
            'country' => 'Indonesia',
            'phone' => '+628119876543',
            'business_address' => 'Plaza Mandiri Lt 12, Jakarta',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'name' => 'Admin Managing Director']);

        $sales = User::factory()->create(['role' => 'sales_representative', 'is_active' => true]);
        $this->actingAs($sales)->put(route('sales.profile.update'), [
            'name' => 'Senior Sales Executive',
            'phone' => '+628123456789',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $sales->id, 'name' => 'Senior Sales Executive']);
    }
}
