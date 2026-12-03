<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Business;
use App\Models\Category;
use App\Models\Document;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PalmTradePagesAndGovernanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_and_contact_form_saves_to_postgresql(): void
    {
        $this->seed();

<<<<<<< HEAD
        $this->get('/')->assertOk()->assertSee('PT Palm Lampung')->assertSee('PT Salim Ivomas Tbk');
        $this->get('/products')->assertOk()->assertSee('Crude Palm Oil');
        $this->get('/exporters')->assertOk()->assertSee('PT Bumi Madu');
        $this->get('/about')->assertOk();
        $this->get('/export-process')->assertOk()->assertSee('Shipment Tracking');
=======
        $this->get('/')
            ->assertOk()
            ->assertSee('PT Palm Lampung')
            ->assertSee('PT Salim Ivomas Tbk')
            ->assertSee('Papan Harga Indikatif')
            ->assertSee('Tentang PalmTrade')
            ->assertSee('Minta Penawaran')
            ->assertSee('Lihat Produk')
            ->assertSee('Ajukan RFQ')
            ->assertSee('Lihat Detail')
            ->assertSee('Daftar sebagai Eksportir')
            ->assertDontSee('Explore Solutions')
            ->assertDontSee('Learn More')
            ->assertDontSee('Explore Products')
            ->assertDontSee('Become an Exporter');
        $this->get('/products')->assertOk()->assertSee('Crude Palm Oil');
        $this->get('/exporters')->assertOk()->assertSee('PT Bumi Madu');
        $this->get('/about')->assertOk();
        $this->get('/export-process')->assertOk()->assertSee('8. Pelacakan Pengapalan');
>>>>>>> e97a005 (update penampilan)
        $this->get('/contact')->assertOk();

        $product = Product::query()->firstOrFail();
        $this->get(route('products.show', $product))->assertOk()->assertSee($product->name);

        $business = Business::query()->approved()->firstOrFail();
        $this->get(route('exporters.show', $business))->assertOk()->assertSee($business->business_name);

        $this->post(route('contact.store'), [
            'name' => 'International Trade Buyer',
            'email' => 'trade@importer.eu',
            'company_name' => 'Rotterdam Oils BV',
            'country' => 'Netherlands',
            'subject' => 'Bulk RBDPO Partnership',
            'message' => 'Looking for 500 MT monthly supply.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'trade@importer.eu',
            'company_name' => 'Rotterdam Oils BV',
        ]);
    }

    public function test_all_role_dashboards_and_admin_governance_pages_render_cleanly(): void
    {
        $this->seed();

        $admin = User::query()->where('email', 'admin@palmtrade.id')->firstOrFail();
        $exporter = User::query()->where('email', 'lampung@palmtrade.id')->firstOrFail();
        $buyer = User::query()->where('email', 'buyer@palmtrade.id')->firstOrFail();

        // Exporter pages
        $this->actingAs($exporter)->get(route('exporter.dashboard'))->assertOk();
<<<<<<< HEAD
        $this->actingAs($exporter)->get(route('exporter.profile'))->assertOk();
=======
        $this->actingAs($exporter)->get(route('exporter.settings'))->assertOk()->assertSee('Profil Perusahaan');
>>>>>>> e97a005 (update penampilan)
        $this->actingAs($exporter)->get(route('exporter.products.index'))->assertOk();
        $this->actingAs($exporter)->get(route('exporter.products.create'))->assertOk();
        $this->actingAs($exporter)->get(route('exporter.documents.index'))->assertOk();
        $this->actingAs($exporter)->get(route('exporter.inquiries.index'))->assertOk();
        $this->actingAs($exporter)->get(route('exporter.orders.index'))->assertOk();
        $this->actingAs($exporter)->get(route('exporter.payments.index'))->assertOk();
        $this->actingAs($exporter)->get(route('exporter.trackings.index'))->assertOk();

        // Buyer pages
<<<<<<< HEAD
        $this->actingAs($buyer)->get(route('buyer.dashboard'))->assertOk();
        $this->actingAs($buyer)->get(route('buyer.profile'))->assertOk();
=======
        $this->actingAs($buyer)->get(route('buyer.dashboard'))->assertOk()->assertSee('Jelajahi Produk Sawit');
        $this->actingAs($buyer)->get(route('buyer.settings'))->assertOk()->assertSee('Profil Perusahaan');
>>>>>>> e97a005 (update penampilan)
        $this->actingAs($buyer)->get(route('buyer.inquiries.index'))->assertOk();
        $this->actingAs($buyer)->get(route('buyer.quotations.index'))->assertOk();
        $this->actingAs($buyer)->get(route('buyer.inquiries.create'))->assertOk();
        $this->actingAs($buyer)->get(route('buyer.orders.index'))->assertOk();
        $this->actingAs($buyer)->get(route('buyer.payments.index'))->assertOk();
        $this->actingAs($buyer)->get(route('buyer.trackings.index'))->assertOk();

        // Admin pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.exporters.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.documents.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bank-accounts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.logs.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.profile'))->assertOk();

        // CSV Export
        $csv = $this->actingAs($admin)->get(route('admin.reports.export'));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }

    public function test_admin_can_manage_categories_bank_accounts_and_documents(): void
    {
        $this->seed();
        Storage::fake('private');

        $admin = User::query()->where('email', 'admin@palmtrade.id')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Palm Fatty Acid Distillate',
            'description' => 'PFAD industrial grade',
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('categories', ['name' => 'Palm Fatty Acid Distillate']);

        $this->actingAs($admin)->post(route('admin.bank-accounts.store'), [
            'bank_name' => 'BNI Corporate',
            'account_number' => '8800-1122-33',
            'account_holder' => 'PT PalmTrade Escrow',
            'swift_code' => 'BNINIDJA',
            'currency' => 'USD',
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('bank_accounts', ['bank_name' => 'BNI Corporate']);
    }

    public function test_postgresql_constraints_prevent_duplicate_order_and_duplicate_verified_payment(): void
    {
        $this->seed();

        $buyer = User::query()->where('email', 'buyer@palmtrade.id')->firstOrFail();
        $product = Product::query()->firstOrFail();

        $inquiry = Inquiry::query()->create([
            'buyer_id' => $buyer->id,
            'exporter_id' => $product->exporter_id,
            'product_id' => $product->id,
            'quantity' => 100,
            'unit' => 'MT',
            'destination_country' => 'Singapore',
            'status' => 'accepted',
        ]);

        $order = Order::query()->create([
            'inquiry_id' => $inquiry->id,
            'buyer_id' => $buyer->id,
            'exporter_id' => $product->exporter_id,
            'product_id' => $product->id,
            'quantity' => 100,
            'unit' => 'MT',
            'agreed_price' => 880.00,
            'total_price' => 88000.00,
            'currency' => 'USD',
            'destination_country' => 'Singapore',
            'status' => 'pending_payment',
        ]);

        $duplicateOrderThrown = false;
        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($inquiry, $buyer, $product): void {
                Order::query()->create([
                    'inquiry_id' => $inquiry->id,
                    'buyer_id' => $buyer->id,
                    'exporter_id' => $product->exporter_id,
                    'product_id' => $product->id,
                    'quantity' => 100,
                    'unit' => 'MT',
                    'agreed_price' => 880.00,
                    'total_price' => 88000.00,
                    'currency' => 'USD',
                    'destination_country' => 'Singapore',
                    'status' => 'pending_payment',
                ]);
            });
        } catch (QueryException) {
            $duplicateOrderThrown = true;
        }
        $this->assertTrue($duplicateOrderThrown, 'PostgreSQL unique constraint must prevent duplicate orders from the same inquiry.');

        Payment::query()->create([
            'order_id' => $order->id,
            'buyer_id' => $buyer->id,
            'bank_name' => 'DBS',
            'account_name' => 'Global Oils',
            'amount' => 88000.00,
            'currency' => 'USD',
            'payment_date' => now(),
            'payment_proof' => 'payments/test1.pdf',
            'payment_status' => 'verified',
        ]);

        $duplicateVerifiedPaymentThrown = false;
        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($order, $buyer): void {
                Payment::query()->create([
                    'order_id' => $order->id,
                    'buyer_id' => $buyer->id,
                    'bank_name' => 'DBS',
                    'account_name' => 'Global Oils',
                    'amount' => 88000.00,
                    'currency' => 'USD',
                    'payment_date' => now(),
                    'payment_proof' => 'payments/test2.pdf',
                    'payment_status' => 'verified',
                ]);
            });
        } catch (QueryException) {
            $duplicateVerifiedPaymentThrown = true;
        }
        $this->assertTrue($duplicateVerifiedPaymentThrown, 'PostgreSQL partial unique index must prevent two verified payments for one order.');
    }

    public function test_cross_menu_state_synchronization_across_admin_exporter_buyer_and_catalog(): void
    {
        $this->seed();
        Storage::fake('private');

        $admin = User::query()->where('email', 'admin@palmtrade.id')->firstOrFail();
        $exporterUser = User::query()->where('email', 'lampung@palmtrade.id')->firstOrFail();
        $business = $exporterUser->business;
        $product = $business->products()->firstOrFail();
        $category = $product->category;

        // 1. Suspending Exporter in User Management syncs Business verification_status & hides from catalog
        $this->actingAs($admin)->patch(route('admin.users.status', $exporterUser), [
            'status' => 'suspended',
        ])->assertRedirect();

        $this->assertSame('suspended', $business->fresh()->verification_status);
        $this->get(route('products.show', $product))->assertNotFound();
        $this->get(route('exporters.show', $business))->assertNotFound();

        // Re-approving Exporter in User Management restores visibility
        $this->actingAs($admin)->patch(route('admin.users.status', $exporterUser), [
            'status' => 'approved',
        ])->assertRedirect();
        $this->assertSame('approved', $business->fresh()->verification_status);
        $this->get(route('products.show', $product))->assertOk();

        // 2. Deactivating Category hides its products from catalog
        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => $category->name,
            'description' => $category->description,
        ])->assertRedirect(); // is_active omitted => false

        $this->assertFalse($category->fresh()->is_active);
        $this->get(route('products.show', $product))->assertNotFound();

        // Re-activate Category
        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => $category->name,
            'description' => $category->description,
            'is_active' => 1,
        ])->assertRedirect();
        $this->get(route('products.show', $product))->assertOk();

        // 3. Approving pending Exporter in Exporter Verification syncs pending legality documents
        $pendingBiz = Business::query()->where('verification_status', 'pending')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.exporters.verify', $pendingBiz), [
            'action' => 'approve',
            'approve_documents' => 1,
        ])->assertRedirect();
        $this->assertSame(0, $pendingBiz->documents()->where('verification_status', 'pending')->count());

        // 4. Deactivating Bank Account blocks Buyer from paying to it
        $buyer = User::query()->where('email', 'buyer@palmtrade.id')->firstOrFail();
        $bank = BankAccount::query()->active()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.bank-accounts.update', $bank), [
            'bank_name' => $bank->bank_name,
            'account_number' => $bank->account_number,
            'account_holder' => $bank->account_holder,
            'currency' => $bank->currency,
        ])->assertRedirect();
        $this->assertFalse($bank->fresh()->is_active);

        $inq = Inquiry::query()->create([
            'buyer_id' => $buyer->id,
            'exporter_id' => $business->id,
            'product_id' => $product->id,
            'quantity' => 100,
            'unit' => 'MT',
            'destination_country' => 'Singapore',
            'status' => 'accepted',
        ]);
        $ord = Order::query()->create([
            'inquiry_id' => $inq->id,
            'buyer_id' => $buyer->id,
            'exporter_id' => $business->id,
            'product_id' => $product->id,
            'quantity' => 100,
            'unit' => 'MT',
            'agreed_price' => 880,
            'total_price' => 88000,
            'currency' => 'USD',
            'destination_country' => 'Singapore',
            'status' => 'pending_payment',
        ]);

        $this->actingAs($buyer)->post(route('buyer.orders.payment', $ord), [
            'bank_account_id' => $bank->id,
            'bank_name' => 'DBS',
            'account_name' => 'Global Oils',
            'amount' => 88000,
            'payment_date' => now()->format('Y-m-d'),
            'payment_proof' => UploadedFile::fake()->create('proof.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('bank_account_id');

        // 5. Exporter negotiations=1 filter works
        $this->actingAs($exporterUser)->get(route('exporter.inquiries.index', ['negotiations' => 1]))
            ->assertOk()
<<<<<<< HEAD
            ->assertSee('Quotations & Negosiasi Harga');
=======
            ->assertSee('Penawaran & Negosiasi');
>>>>>>> e97a005 (update penampilan)

        // 6. Deleting one product in Admin Product Management decreases product count in Exporter Verification
        $initialCount = $business->products()->count();
        $this->assertGreaterThanOrEqual(2, $initialCount);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $expectedAfterDelete = $initialCount - 1;
        $this->assertSame($expectedAfterDelete, $business->fresh()->products()->count());

        $this->actingAs($admin)->get(route('admin.exporters.index'))
            ->assertOk()
            ->assertSee("{$expectedAfterDelete} Produk");

        $this->actingAs($admin)->get(route('admin.exporters.show', $business))
            ->assertOk()
            ->assertSee("Produk Perusahaan ({$expectedAfterDelete})");
    }
<<<<<<< HEAD
=======

    public function test_homepage_hides_zero_product_exporters_and_uses_company_monograms(): void
    {
        $this->seed();

        $emptyExporterUser = User::query()->create([
            'name' => 'Empty Exporter',
            'email' => 'empty.exporter@palmtrade.id',
            'password' => 'password',
            'role' => 'exporter',
            'country' => 'Indonesia',
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        Business::query()->create([
            'user_id' => $emptyExporterUser->id,
            'business_name' => 'PT Tanpa Produk Nusantara',
            'address' => 'Dumai, Riau',
            'country' => 'Indonesia',
            'business_type' => 'Exporter',
            'legal_number' => 'NIB-0000111122223',
            'verification_status' => 'approved',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('PT Tanpa Produk Nusantara')
            ->assertSee('PL')
            ->assertSee('SI')
            ->assertSee('BM');
    }

    public function test_locale_switch_persists_across_public_and_role_dashboards_and_formats_values(): void
    {
        $this->seed();

        // Default ID locale
        $this->get('/')
            ->assertOk()
            ->assertSee('Papan Harga Indikatif')
            ->assertSee('Minta Penawaran');

        // Guest switches to EN
        $this->from('/')
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect('/')
            ->assertCookie('palmtrade_locale', 'en');

        $this->get('/')
            ->assertOk()
            ->assertSee('Indicative Price Board')
            ->assertSee('Request Quote')
            ->assertSee('View Products');

        $this->get('/export-process')
            ->assertOk()
            ->assertSee('8. Shipment Tracking');

        // Authenticated buyer keeps EN and stores preferred_locale in DB
        $buyer = User::query()->where('email', 'buyer@palmtrade.id')->firstOrFail();
        $this->actingAs($buyer)
            ->from(route('buyer.dashboard'))
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('buyer.dashboard'));

        $this->assertSame('en', $buyer->fresh()->preferred_locale);

        $this->actingAs($buyer->fresh())
            ->get(route('buyer.settings'))
            ->assertOk()
            ->assertSee('Company Profile')
            ->assertSee('Buyer Workspace');

        // Locale formatters respect active locale
        app()->setLocale('id');
        $this->assertSame('1.250.000', pt_number(1250000));
        $this->assertSame('3 Des 2026', pt_date('2026-12-03'));

        app()->setLocale('en');
        $this->assertSame('1,250,000', pt_number(1250000));
        $this->assertSame('Dec 3, 2026', pt_date('2026-12-03'));

        // Switching back to ID persists
        $this->actingAs($buyer->fresh())
            ->from(route('buyer.dashboard'))
            ->post(route('locale.update'), ['locale' => 'id'])
            ->assertRedirect(route('buyer.dashboard'));

        $this->assertSame('id', $buyer->fresh()->preferred_locale);
        $this->actingAs($buyer->fresh())
            ->get(route('buyer.settings'))
            ->assertOk()
            ->assertSee('Profil Perusahaan');
    }
>>>>>>> e97a005 (update penampilan)
}
