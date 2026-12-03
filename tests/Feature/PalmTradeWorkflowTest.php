<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Business;
use App\Models\Category;
use App\Models\Document;
use App\Models\Inquiry;
use App\Models\Negotiation;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PalmTradeWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);
    }

    private function createExporter(string $businessName = 'PT Palm Lampung', string $verificationStatus = 'approved'): array
    {
        $user = User::factory()->create([
            'role' => 'exporter',
            'company_name' => $businessName,
            'country' => 'Indonesia',
            'status' => $verificationStatus === 'approved' ? 'approved' : 'pending',
            'email_verified_at' => now(),
        ]);

        $business = Business::query()->create([
            'user_id' => $user->id,
            'business_name' => $businessName,
            'address' => 'Jl. Raya Pelabuhan No. 1',
            'country' => 'Indonesia',
            'business_type' => 'Producer & Exporter',
            'legal_number' => 'NIB-'.fake()->unique()->numerify('##########'),
            'verification_status' => $verificationStatus,
        ]);

        return [$user, $business];
    }

    private function createCategory(string $name = 'Crude Palm Oil'): Category
    {
        return Category::query()->firstOrCreate(
            ['name' => $name],
            ['description' => 'Palm oil category', 'is_active' => true]
        );
    }

    private function createApprovedProduct(Business $business, ?Category $category = null, array $overrides = []): Product
    {
        $category ??= $this->createCategory();

        return Product::query()->create(array_merge([
            'exporter_id' => $business->id,
            'category_id' => $category->id,
            'name' => 'Crude Palm Oil Grade A',
            'sku' => 'SKU-'.fake()->unique()->numerify('#####'),
            'description' => 'High grade Indonesian CPO',
            'origin_country' => 'Indonesia',
            'price' => 880.00,
            'currency' => 'USD',
            'price_unit' => 'MT',
            'moq' => 50.00,
            'production_capacity' => 5000.00,
            'packaging' => 'Flexibag',
            'target_countries' => 'India, China',
            'verification_status' => 'approved',
            'status' => 'approved',
        ], $overrides));
    }

    public function test_1_buyer_can_register_and_verify_email_with_product_redirect(): void
    {
        [, $business] = $this->createExporter();
        $product = $this->createApprovedProduct($business);

        $redirectPath = '/buyer/inquiries/create?product_id='.$product->id;

        $response = $this->post('/register', [
            'name' => 'Elena Buyer',
            'email' => 'elena@globaloils.sg',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'company_name' => 'Global Oils SG',
            'country' => 'Singapore',
            'phone' => '+65 9000 1111',
            'redirect_to' => $redirectPath,
        ]);

        $response->assertRedirect(route('verification.notice'));

        $buyer = User::query()->where('email', 'elena@globaloils.sg')->firstOrFail();
        $this->assertSame('buyer', $buyer->role);
        $this->assertNull($buyer->email_verified_at);

        $verifyUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), [
            'id' => $buyer->id,
            'hash' => sha1($buyer->email),
        ]);

        $this->actingAs($buyer)->get($verifyUrl)->assertRedirect($redirectPath);
        $this->assertNotNull($buyer->fresh()->email_verified_at);
    }

    public function test_2_exporter_can_register_with_legality_document_as_pending(): void
    {
        Storage::fake('private');

        $response = $this->post('/register/exporter', [
            'name' => 'Budi Santoso',
            'email' => 'budi@bumisawit.co.id',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'phone' => '+62 811 222 333',
            'country' => 'Indonesia',
            'business_name' => 'PT Bumi Sawit Mandiri',
            'business_type' => 'Producer & Exporter',
            'legal_number' => 'NIB-9988776655',
            'address' => 'Medan, Sumatera Utara',
            'document_type' => 'NIB',
            'document_title' => 'NIB Perusahaan',
            'legality_document' => UploadedFile::fake()->create('nib.pdf', 300, 'application/pdf'),
        ]);

        $response->assertRedirect(route('exporter.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi@bumisawit.co.id',
            'role' => 'exporter',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('businesses', [
            'business_name' => 'PT Bumi Sawit Mandiri',
            'verification_status' => 'pending',
        ]);
        $this->assertDatabaseHas('documents', [
            'title' => 'NIB Perusahaan',
            'verification_status' => 'pending',
        ]);
    }

    public function test_3_all_three_roles_can_login_to_their_own_dashboard(): void
    {
        $admin = $this->createAdmin();
        [$exporter] = $this->createExporter();
        $buyer = User::factory()->create(['role' => 'buyer', 'status' => 'approved']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => $exporter->email, 'password' => 'password'])
            ->assertRedirect(route('exporter.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => $buyer->email, 'password' => 'password'])
            ->assertRedirect(route('buyer.dashboard'));
    }

    public function test_4_strict_role_and_ownership_access_control(): void
    {
        $admin = $this->createAdmin();
        [$expUserA, $bizA] = $this->createExporter('PT Palm Lampung');
        [$expUserB, $bizB] = $this->createExporter('PT Salim Ivomas Tbk');
        $buyerA = User::factory()->create(['role' => 'buyer']);
        $buyerB = User::factory()->create(['role' => 'buyer']);

        $prodA = $this->createApprovedProduct($bizA);

        // Role boundaries
        $this->actingAs($buyerA)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($buyerA)->get('/exporter/dashboard')->assertForbidden();
        $this->actingAs($expUserA)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($expUserA)->get('/buyer/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/exporter/dashboard')->assertForbidden();

        // Cross-exporter product isolation
        $this->actingAs($expUserB)->get(route('exporter.products.edit', $prodA))->assertForbidden();

        // Admin cannot be registered publicly (role param ignored)
        auth()->logout();
        $this->post('/register', [
            'name' => 'Fake Admin',
            'email' => 'fakeadmin@test.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'company_name' => 'Hack Corp',
            'country' => 'ID',
            'phone' => '123',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', ['email' => 'fakeadmin@test.com', 'role' => 'buyer']);

        // Cross-buyer inquiry isolation
        $inquiry = Inquiry::query()->create([
            'buyer_id' => $buyerA->id,
            'exporter_id' => $bizA->id,
            'product_id' => $prodA->id,
            'quantity' => 100,
            'unit' => 'MT',
            'destination_country' => 'Singapore',
            'status' => 'pending',
        ]);
        $this->actingAs($buyerB)->get(route('buyer.inquiries.show', $inquiry))->assertForbidden();
        $this->actingAs($expUserB)->get(route('exporter.inquiries.show', $inquiry))->assertForbidden();
    }

    public function test_5_admin_can_approve_and_reject_exporter_verification(): void
    {
        $admin = $this->createAdmin();
        [$expUser, $biz] = $this->createExporter('PT Pending Sawit', 'pending');

        // Reject first
        $this->actingAs($admin)->post(route('admin.exporters.verify', $biz), [
            'action' => 'reject',
            'rejection_reason' => 'NIB document scan is illegible',
        ])->assertRedirect();

        $this->assertDatabaseHas('businesses', [
            'id' => $biz->id,
            'verification_status' => 'rejected',
            'rejection_reason' => 'NIB document scan is illegible',
        ]);

        // Exporter resubmits
        $this->actingAs($expUser)->post(route('exporter.profile.resubmit'))->assertRedirect();
        $this->assertDatabaseHas('businesses', ['id' => $biz->id, 'verification_status' => 'pending']);

        // Admin approves
        $this->actingAs($admin)->post(route('admin.exporters.verify', $biz), [
            'action' => 'approve',
        ])->assertRedirect();
        $this->assertDatabaseHas('businesses', ['id' => $biz->id, 'verification_status' => 'approved']);
    }

    public function test_6_and_7_product_submission_moderation_and_catalog_visibility(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory();
        [$pendingExp, $pendingBiz] = $this->createExporter('PT Unverified', 'pending');
        [$approvedExp, $approvedBiz] = $this->createExporter('PT Verified', 'approved');

        // Unverified exporter cannot create product
        $this->actingAs($pendingExp)->post(route('exporter.products.store'), [
            'category_id' => $category->id,
            'name' => 'Blocked CPO',
            'sku' => 'BLK-001',
            'description' => 'Should be blocked',
            'origin_country' => 'Indonesia',
            'price' => 850,
            'currency' => 'USD',
            'price_unit' => 'MT',
            'moq' => 50,
        ])->assertForbidden();

        // Approved exporter submits product -> pending
        $this->actingAs($approvedExp)->post(route('exporter.products.store'), [
            'category_id' => $category->id,
            'name' => 'Verified Exporter CPO',
            'sku' => 'VER-CPO-001',
            'description' => 'High purity CPO',
            'origin_country' => 'Indonesia',
            'price' => 890,
            'currency' => 'USD',
            'price_unit' => 'MT',
            'moq' => 100,
        ])->assertRedirect(route('exporter.products.index'));

        $product = Product::query()->where('sku', 'VER-CPO-001')->firstOrFail();
        $this->assertSame('pending', $product->verification_status);

        // Not visible in catalog yet
        $this->get(route('products.show', $product))->assertNotFound();

        // Admin approves product -> visible in catalog
        $this->actingAs($admin)->post(route('admin.products.moderate', $product), [
            'action' => 'approve',
        ])->assertRedirect();

        $this->get(route('products.show', $product))->assertOk()->assertSee('Verified Exporter CPO');
    }

    public function test_8_catalog_search_and_multi_exporter_filtering(): void
    {
        $catCpo = $this->createCategory('Crude Palm Oil');
        $catRpo = $this->createCategory('Refined Palm Oil');
        [, $bizLampung] = $this->createExporter('PT Palm Lampung');
        [, $bizIvomas] = $this->createExporter('PT Salim Ivomas Tbk');

        $this->createApprovedProduct($bizLampung, $catCpo, ['name' => 'Lampung Crude Palm Oil', 'price' => 850]);
        $this->createApprovedProduct($bizIvomas, $catRpo, ['name' => 'Ivomas Refined Palm Oil', 'price' => 950]);

        $this->get(route('products.index', ['exporter' => $bizLampung->id]))
            ->assertOk()
            ->assertSee('Lampung Crude Palm Oil')
            ->assertDontSee('Ivomas Refined Palm Oil');

        $this->get(route('products.index', ['q' => 'Ivomas']))
            ->assertOk()
            ->assertSee('Ivomas Refined Palm Oil')
            ->assertDontSee('Lampung Crude Palm Oil');
    }

    public function test_9_to_19_complete_b2b_transaction_lifecycle_on_postgresql(): void
    {
        Storage::fake('private');

        $admin = $this->createAdmin();
        [$expLampung, $bizLampung] = $this->createExporter('PT Palm Lampung');
        [$expIvomas, $bizIvomas] = $this->createExporter('PT Salim Ivomas Tbk');
        $buyer = User::factory()->create(['role' => 'buyer', 'company_name' => 'Global Oils Ltd', 'country' => 'India']);

        $prodLampung = $this->createApprovedProduct($bizLampung, null, ['name' => 'Lampung CPO', 'price' => 900.00, 'moq' => 50]);
        $this->createApprovedProduct($bizIvomas, null, ['name' => 'Ivomas RPO', 'price' => 950.00, 'moq' => 50]);

        $bank = BankAccount::query()->create([
            'bank_name' => 'Bank Mandiri',
            'account_number' => '123-456-7890',
            'account_holder' => 'PT PalmTrade Escrow',
            'swift_code' => 'BMRIIDJA',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        // 9. Buyer sends Inquiry ONLY to PT Palm Lampung
        $this->actingAs($buyer)->post(route('buyer.inquiries.store'), [
            'product_id' => $prodLampung->id,
            'quantity' => 100,
            'destination_country' => 'India',
            'destination_port' => 'Nhava Sheva',
            'message' => 'Need 100 MT CPO CIF Nhava Sheva',
        ])->assertRedirect();

        $inquiry = Inquiry::query()->firstOrFail();
        $this->assertSame($bizLampung->id, $inquiry->exporter_id);
        $this->assertNotSame($bizIvomas->id, $inquiry->exporter_id);

        // PT Salim Ivomas Tbk CANNOT see PT Palm Lampung's inquiry
        $this->actingAs($expIvomas)->get(route('exporter.inquiries.show', $inquiry))->assertForbidden();

        // 10. Exporter sends Quotation (910 USD/MT), Buyer counters (870 USD/MT), Exporter accepts counter
        $this->actingAs($expLampung)->post(route('exporter.inquiries.quotation', $inquiry), [
            'proposed_price' => 910.00,
            'proposed_quantity' => 100,
            'currency' => 'USD',
            'trade_terms' => 'CIF Nhava Sheva',
            'payment_terms' => 'Manual Bank Transfer T/T',
            'valid_until' => now()->addDays(10)->format('Y-m-d'),
            'message' => 'Initial offer CIF',
        ])->assertRedirect();

        $exporterOffer = Negotiation::query()->where('inquiry_id', $inquiry->id)->firstOrFail();

        $this->actingAs($buyer)->post(route('buyer.inquiries.respond', $inquiry), [
            'action' => 'counter',
            'negotiation_id' => $exporterOffer->id,
            'proposed_price' => 870.00,
            'proposed_quantity' => 120,
            'message' => 'Can do 120 MT at 870 USD/MT',
        ])->assertRedirect();

        $buyerCounter = Negotiation::query()->where('inquiry_id', $inquiry->id)->where('sender_role', 'buyer')->firstOrFail();

        // 11. Exporter accepts counter -> Order & Invoice formed with negotiated final price (870 * 120 = 104400)
        $this->actingAs($expLampung)->post(route('exporter.inquiries.respond', $inquiry), [
            'action' => 'accept',
            'negotiation_id' => $buyerCounter->id,
        ])->assertRedirect();

        $order = Order::query()->where('inquiry_id', $inquiry->id)->firstOrFail();
        $this->assertEquals(870.00, (float) $order->agreed_price);
        $this->assertEquals(120.00, (float) $order->quantity);
        $this->assertEquals(104400.00, (float) $order->total_price);
        $this->assertSame('pending_payment', $order->status);

        // 12. Buyer views Invoice
        $this->actingAs($buyer)->get(route('buyer.orders.invoice', $order))
            ->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee('Bank Mandiri');

        // Exporter CANNOT process order before verified payment
        $this->actingAs($expLampung)->post(route('exporter.orders.trackings.store', $order), [
            'status' => 'shipped',
            'location' => 'Belawan',
            'description' => 'Trying early ship',
        ])->assertForbidden();

        // 13. Buyer uploads payment proof -> waiting_verification
        $this->actingAs($buyer)->post(route('buyer.orders.payment', $order), [
            'bank_account_id' => $bank->id,
            'bank_name' => 'HDFC Bank',
            'account_name' => 'Global Oils Ltd',
            'reference_number' => 'SWIFT-001',
            'amount' => 100000.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_proof' => UploadedFile::fake()->create('proof1.pdf', 200, 'application/pdf'),
        ])->assertRedirect();

        $payment1 = Payment::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('waiting_verification', $payment1->payment_status);
        $this->assertSame('payment_review', $order->fresh()->status);

        // Exporter CANNOT verify payment
        $this->actingAs($expLampung)->post(route('admin.payments.verify', $payment1), [
            'action' => 'verify',
        ])->assertForbidden();

        // 14. Admin rejects payment with reason -> order returns to pending_payment
        $this->actingAs($admin)->post(route('admin.payments.verify', $payment1), [
            'action' => 'reject',
            'rejection_reason' => 'Shortfall of USD 4,400 from invoice total',
        ])->assertRedirect();

        $this->assertSame('rejected', $payment1->fresh()->payment_status);
        $this->assertSame('pending_payment', $order->fresh()->status);

        // 15. Buyer re-uploads full payment proof
        $this->actingAs($buyer)->post(route('buyer.orders.payment', $order), [
            'bank_account_id' => $bank->id,
            'bank_name' => 'HDFC Bank',
            'account_name' => 'Global Oils Ltd',
            'reference_number' => 'SWIFT-002',
            'amount' => 104400.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_proof' => UploadedFile::fake()->image('proof2.jpg'),
        ])->assertRedirect();

        $payment2 = Payment::query()->where('order_id', $order->id)->latest('id')->firstOrFail();
        $this->assertSame('waiting_verification', $payment2->payment_status);

        // 16. Admin verifies payment -> order moves to processing
        $this->actingAs($admin)->post(route('admin.payments.verify', $payment2), [
            'action' => 'verify',
        ])->assertRedirect();

        $this->assertSame('verified', $payment2->fresh()->payment_status);
        $this->assertSame('processing', $order->fresh()->status);

        // 17. Exporter uploads export document
        $this->actingAs($expLampung)->post(route('exporter.orders.documents.store', $order), [
            'title' => 'Bill of Lading BL-991',
            'document_type' => 'Bill of Lading',
            'document_file' => UploadedFile::fake()->create('bl.pdf', 150, 'application/pdf'),
        ])->assertRedirect();

        $this->assertDatabaseHas('order_documents', ['order_id' => $order->id, 'title' => 'Bill of Lading BL-991']);

        // 18. Exporter updates tracking -> shipped
        $this->actingAs($expLampung)->post(route('exporter.orders.trackings.store', $order), [
            'status' => 'shipped',
            'location' => 'Port of Panjang, Lampung',
            'carrier' => 'Maersk Line',
            'tracking_reference' => 'MAEU-882910',
            'description' => 'Vessel departed Panjang port',
        ])->assertRedirect();

        $this->assertSame('shipped', $order->fresh()->status);

        // 19. Exporter completes shipment -> order completed, Buyer sees tracking
        $this->actingAs($expLampung)->post(route('exporter.orders.trackings.store', $order), [
            'status' => 'completed',
            'location' => 'Port of Nhava Sheva, India',
            'carrier' => 'Maersk Line',
            'tracking_reference' => 'MAEU-882910',
            'description' => 'Cargo discharged and received by buyer',
        ])->assertRedirect();

        $this->assertSame('completed', $order->fresh()->status);

        $this->actingAs($buyer)->get(route('buyer.orders.show', $order))
            ->assertOk()
            ->assertSee('MAEU-882910')
            ->assertSee('Bill of Lading BL-991');
    }
}
