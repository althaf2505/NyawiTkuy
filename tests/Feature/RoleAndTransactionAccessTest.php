<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\QuotationOffer;
use App\Models\QuotationOfferItem;
use App\Models\Shipment;
use App\Models\ShipmentUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleAndTransactionAccessTest extends TestCase
{
    use RefreshDatabase;

    /** 1. Buyer berhasil login. */
    public function test_1_buyer_can_login_successfully(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $response = $this->post('/login', [
            'email' => $buyer->email,
            'password' => 'password',
        ]);
        $response->assertRedirect('/buyer/dashboard');
        $this->assertAuthenticatedAs($buyer);
    }

    /** 2. Admin berhasil login. */
    public function test_2_admin_can_login_successfully(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    /** 3. Sales Representative berhasil login. */
    public function test_3_sales_representative_can_login_successfully(): void
    {
        $sales = User::factory()->create(['role' => 'sales_representative', 'is_active' => true]);
        $response = $this->post('/login', [
            'email' => $sales->email,
            'password' => 'password',
        ]);
        $response->assertRedirect('/sales/dashboard');
        $this->assertAuthenticatedAs($sales);
    }

    /** 4. Buyer tidak bisa membuka dashboard admin. */
    public function test_4_buyer_cannot_access_admin_dashboard(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $this->actingAs($buyer)->get('/admin/dashboard')->assertForbidden();
    }

    /** 5. Sales Representative tidak bisa membuka dashboard admin. */
    public function test_5_sales_representative_cannot_access_admin_dashboard(): void
    {
        $sales = User::factory()->create(['role' => 'sales_representative', 'is_active' => true]);
        $this->actingAs($sales)->get('/admin/dashboard')->assertForbidden();
    }

    /** 6. Buyer tidak bisa melihat RFQ buyer lain. */
    public function test_6_buyer_cannot_view_another_buyers_rfq(): void
    {
        $buyer1 = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $buyer2 = User::factory()->create(['role' => 'buyer', 'is_active' => true]);

        $quotation = Quotation::query()->create([
            'user_id' => $buyer1->id,
            'destination_country' => 'Singapore',
            'status' => 'submitted',
        ]);

        $this->actingAs($buyer2)->get(route('buyer.quotations.show', $quotation))->assertForbidden();
    }

    /** 7. Buyer dapat mengajukan RFQ untuk produk aktif. */
    public function test_7_buyer_can_submit_rfq_for_active_product(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $active = $this->product(['is_active' => true, 'moq' => 10]);

        $payload = [
            'product_id' => $active->id,
            'quantity' => 10,
            'unit' => 'MT',
            'destination_country' => 'India',
            'destination_port' => 'Port of Nhava Sheva',
            'notes' => 'Bulk commercial order inquiry',
        ];

        $this->actingAs($buyer)->post(route('buyer.quotations.store'), $payload)->assertRedirect(route('buyer.quotations.index'));
        $this->assertDatabaseHas('quotations', [
            'user_id' => $buyer->id,
            'destination_country' => 'India',
            'status' => 'submitted',
        ]);
    }

    /** 8. Buyer tidak bisa mengajukan RFQ untuk produk nonaktif. */
    public function test_8_buyer_cannot_submit_rfq_for_inactive_product(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $inactive = $this->product(['is_active' => false, 'moq' => 10]);

        $payload = [
            'product_id' => $inactive->id,
            'quantity' => 10,
            'unit' => 'MT',
            'destination_country' => 'Singapore',
        ];

        $this->actingAs($buyer)->post(route('buyer.quotations.store'), $payload)->assertNotFound();
    }

    /** 9. Seller dapat memberikan penawaran. */
    public function test_9_seller_can_provide_quotation_offer(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $product = $this->product();

        $quotation = Quotation::query()->create([
            'user_id' => $buyer->id,
            'destination_country' => 'China',
            'status' => 'submitted',
        ]);
        QuotationItem::query()->create([
            'quotation_id' => $quotation->id,
            'product_id' => $product->id,
            'quantity' => 100,
            'unit' => 'MT',
        ]);

        $this->actingAs($admin)->post(route('admin.quotations.offer', $quotation), [
            'unit_price' => 920.50,
            'quantity' => 100,
            'currency' => 'USD',
            'trade_terms' => 'FOB Belawan',
            'payment_terms' => 'Irrevocable LC at sight',
            'valid_until' => now()->addDays(14)->format('Y-m-d'),
            'notes' => 'Official exporter quotation valid for 14 days',
        ])->assertRedirect();

        $this->assertDatabaseHas('quotation_offers', [
            'quotation_id' => $quotation->id,
            'offered_by' => 'admin',
            'status' => 'sent',
            'total_amount' => 92050.00,
        ]);
        $this->assertDatabaseHas('quotations', [
            'id' => $quotation->id,
            'status' => 'quoted',
        ]);
    }

    /** 10. Buyer dapat menerima penawaran. */
    public function test_10_buyer_can_accept_quotation_offer(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $product = $this->product();

        $quotation = Quotation::query()->create([
            'user_id' => $buyer->id,
            'destination_country' => 'China',
            'status' => 'quoted',
        ]);
        $offer = QuotationOffer::query()->create([
            'quotation_id' => $quotation->id,
            'version' => 1,
            'offered_by' => 'admin',
            'currency' => 'USD',
            'total_amount' => 50000,
            'trade_terms' => 'FOB',
            'payment_terms' => 'T/T',
            'status' => 'sent',
            'valid_until' => now()->addDays(7),
        ]);
        QuotationOfferItem::query()->create([
            'quotation_offer_id' => $offer->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 50,
            'unit' => 'MT',
            'unit_price' => 1000,
            'total_price' => 50000,
        ]);

        $this->actingAs($buyer)->post(route('buyer.quotations.respond', $quotation), [
            'action' => 'accept',
            'offer_id' => $offer->id,
        ])->assertRedirect(route('buyer.orders.index'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $buyer->id,
            'quotation_id' => $quotation->id,
            'quotation_offer_id' => $offer->id,
            'status' => 'awaiting_payment',
        ]);
    }

    /** 11. Order tidak terbentuk dua kali. */
    public function test_11_order_is_not_formed_twice(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $product = $this->product();

        $quotation = Quotation::query()->create([
            'user_id' => $buyer->id,
            'destination_country' => 'Vietnam',
            'status' => 'quoted',
        ]);
        $offer = QuotationOffer::query()->create([
            'quotation_id' => $quotation->id,
            'version' => 1,
            'offered_by' => 'admin',
            'currency' => 'USD',
            'total_amount' => 20000,
            'trade_terms' => 'CIF',
            'payment_terms' => 'T/T',
            'status' => 'sent',
            'valid_until' => now()->addDays(5),
        ]);
        QuotationOfferItem::query()->create([
            'quotation_offer_id' => $offer->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 20,
            'unit' => 'MT',
            'unit_price' => 1000,
            'total_price' => 20000,
        ]);

        // First accept creates order
        $this->actingAs($buyer)->post(route('buyer.quotations.respond', $quotation), [
            'action' => 'accept',
            'offer_id' => $offer->id,
        ])->assertRedirect(route('buyer.orders.index'));

        $this->assertDatabaseCount('orders', 1);

        // Second accept attempt must be rejected
        $this->actingAs($buyer)->post(route('buyer.quotations.respond', $quotation), [
            'action' => 'accept',
            'offer_id' => $offer->id,
        ]);

        $this->assertDatabaseCount('orders', 1);
    }

    /** 12. Buyer dapat mengunggah bukti pembayaran. */
    public function test_12_buyer_can_upload_payment_proof(): void
    {
        Storage::fake('private');
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $order = $this->createOrder($buyer, ['status' => 'awaiting_payment', 'total_amount' => 45000]);

        $file = UploadedFile::fake()->create('swift_receipt.pdf', 200, 'application/pdf');

        $this->actingAs($buyer)->post(route('buyer.orders.payment', $order), [
            'amount' => 45000,
            'currency' => 'USD',
            'method' => 'Telegraphic Transfer (T/T)',
            'reference' => 'SWIFT-REF-20261125',
            'proof_file' => $file,
            'notes' => '100% advance remittance transferred',
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'amount' => 45000,
            'reference' => 'SWIFT-REF-20261125',
            'status' => 'submitted',
        ]);
    }

    /** 13. Seller dapat memverifikasi pembayaran. */
    public function test_13_seller_can_verify_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $order = $this->createOrder($buyer, ['status' => 'awaiting_payment', 'total_amount' => 45000]);

        $payment = Payment::query()->create([
            'order_id' => $order->id,
            'amount' => 45000,
            'currency' => 'USD',
            'status' => 'submitted',
        ]);

        $this->actingAs($admin)->post(route('admin.payments.verify', $payment), [
            'action' => 'verify',
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'verified',
            'verified_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);
    }

    /** 14. Sales Representative tidak bisa memverifikasi pembayaran. */
    public function test_14_sales_representative_cannot_verify_payment(): void
    {
        $sales = User::factory()->create(['role' => 'sales_representative', 'is_active' => true]);
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $order = $this->createOrder($buyer, ['status' => 'awaiting_payment', 'total_amount' => 10000]);

        $payment = Payment::query()->create([
            'order_id' => $order->id,
            'amount' => 10000,
            'currency' => 'USD',
            'status' => 'submitted',
        ]);

        $this->actingAs($sales)->post(route('admin.payments.verify', $payment), [
            'action' => 'verify',
        ])->assertForbidden();
    }

    /** 15. Buyer hanya dapat melihat order miliknya. */
    public function test_15_buyer_can_only_view_own_order(): void
    {
        $buyer1 = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $buyer2 = User::factory()->create(['role' => 'buyer', 'is_active' => true]);

        $order = $this->createOrder($buyer1, ['status' => 'processing', 'total_amount' => 15000]);

        $this->actingAs($buyer2)->get(route('buyer.orders.show', $order))->assertForbidden();
        $this->actingAs($buyer1)->get(route('buyer.orders.show', $order))->assertOk();
    }

    /** 16. Tracking dapat diperbarui oleh seller. */
    public function test_16_tracking_can_be_updated_by_seller(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);

        $order = $this->createOrder($buyer, ['status' => 'processing', 'total_amount' => 30000]);

        $shipment = Shipment::query()->create([
            'order_id' => $order->id,
            'origin' => 'Port of Belawan',
            'destination' => 'Port of Rotterdam',
            'status' => 'preparing',
        ]);

        $this->actingAs($admin)->put(route('admin.shipments.status', $shipment), [
            'status' => 'in_transit',
            'location' => 'Malacca Strait',
            'title' => 'Vessel departed load port',
            'description' => 'Cargo inspected and cleared customs. Vessel underway.',
        ])->assertRedirect();

        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'status' => 'in_transit',
        ]);
        $this->assertDatabaseHas('shipment_updates', [
            'shipment_id' => $shipment->id,
            'status' => 'in_transit',
            'title' => 'Vessel departed load port',
        ]);
    }

    /** 17. Buyer dapat melihat tracking. */
    public function test_17_buyer_can_view_shipment_tracking(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);
        $order = $this->createOrder($buyer, ['status' => 'shipped', 'total_amount' => 30000]);

        $shipment = Shipment::query()->create([
            'order_id' => $order->id,
            'origin' => 'Port of Belawan',
            'destination' => 'Port of Rotterdam',
            'tracking_reference' => 'BL-PT-ROT-9981',
            'carrier' => 'Evergreen Marine',
            'status' => 'in_transit',
        ]);

        $response = $this->actingAs($buyer)->get(route('buyer.shipments.show', $shipment));
        $response->assertOk();
        $response->assertSee('BL-PT-ROT-9981');
    }

    /** 18. CSV dapat diekspor. */
    public function test_18_csv_can_be_exported(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->get(route('admin.reports.export'));
        $response->assertOk();
        $this->assertTrue(str_contains($response->headers->get('content-type') ?? '', 'text/csv'));
    }

    /** Extra: Admin can create sales representative. */
    public function test_admin_can_create_a_distinct_sales_representative_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.sales-representatives.store'), [
            'name' => 'Sales Coordinator',
            'email' => 'sales.coordinator@example.test',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'sales.coordinator@example.test', 'role' => 'sales_representative']);
    }

    private function product(array $attributes = []): Product
    {
        return Product::query()->create($attributes + [
            'name' => 'Test Palm Oil '.fake()->unique()->word(),
            'sku' => 'SKU-'.fake()->unique()->numerify('#####'),
            'category' => 'CPO',
            'description' => 'Test product',
            'currency' => 'USD',
            'unit' => 'MT',
            'moq' => 1,
            'origin' => 'Indonesia',
            'is_active' => true,
        ]);
    }

    private function createOrder(User $buyer, array $attributes = []): Order
    {
        $quotation = Quotation::query()->create([
            'user_id' => $buyer->id,
            'destination_country' => 'Singapore',
            'status' => 'accepted',
        ]);

        $offer = QuotationOffer::query()->create([
            'quotation_id' => $quotation->id,
            'version' => 1,
            'offered_by' => 'admin',
            'currency' => 'USD',
            'total_amount' => $attributes['total_amount'] ?? 10000,
            'status' => 'accepted',
        ]);

        return Order::query()->create($attributes + [
            'user_id' => $buyer->id,
            'quotation_id' => $quotation->id,
            'quotation_offer_id' => $offer->id,
            'total_amount' => $attributes['total_amount'] ?? 10000,
            'currency' => 'USD',
            'trade_terms' => 'FOB',
            'payment_terms' => 'T/T',
            'status' => $attributes['status'] ?? 'awaiting_payment',
        ]);
    }
}
