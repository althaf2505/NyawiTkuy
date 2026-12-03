<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Business;
use App\Models\Category;
use App\Models\Document;
use App\Models\Product;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account (Internal seeding only)
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@palmtrade.id'],
            [
                'name' => 'PalmTrade Platform Admin',
                'password' => 'password',
                'role' => 'admin',
                'country' => 'Indonesia',
                'phone' => '+62 21 5098 4410',
                'company_name' => 'PalmTrade Indonesia',
                'business_address' => 'Menara Palma Lt. 12, Jakarta Selatan, Indonesia',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        // 2. Buyer Account
        User::query()->updateOrCreate(
            ['email' => 'buyer@palmtrade.id'],
            [
                'name' => 'Marcus Tan',
                'password' => 'password',
                'role' => 'buyer',
                'country' => 'Singapore',
                'phone' => '+65 6812 9000',
                'company_name' => 'Global Oils Pte Ltd',
                'business_address' => '10 Marina Boulevard, Marina Bay Financial Centre, Singapore',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        // 3. Categories
        $categories = [];
        foreach ([
            ['name' => 'Crude Palm Oil', 'description' => 'Unrefined crude palm oil extracted from fresh oil palm fruit bunches.'],
            ['name' => 'Refined Palm Oil', 'description' => 'RBD Palm Oil and RBD Palm Olein for food manufacturing and industrial applications.'],
            ['name' => 'Palm Kernel', 'description' => 'High-yield palm kernel and crushed kernel derivatives for oleochemicals.'],
            ['name' => 'Crude Palm Kernel Oil', 'description' => 'CPKO extracted from palm kernels with rich lauric acid profile.'],
        ] as $catData) {
            $categories[$catData['name']] = Category::query()->updateOrCreate(
                ['slug' => Str::slug($catData['name'])],
                [
                    'name' => $catData['name'],
                    'description' => $catData['description'],
                    'is_active' => true,
                ]
            );
        }

        // 4. Destination Bank Accounts (Admin-managed)
        BankAccount::query()->updateOrCreate(
            ['account_number' => '123-00-9988776-5'],
            [
                'bank_name' => 'Bank Mandiri (Persero) Tbk',
                'account_holder' => 'PT PalmTrade Escrow Indonesia',
                'swift_code' => 'BMRIIDJA',
                'branch' => 'Jakarta Sudirman Corporate',
                'currency' => 'USD',
                'instructions' => 'Cantumkan nomor Invoice pada berita transfer T/T SWIFT MT103.',
                'is_active' => true,
            ]
        );

        BankAccount::query()->updateOrCreate(
            ['account_number' => '0098-4455-2211'],
            [
                'bank_name' => 'Bank Central Asia (BCA)',
                'account_holder' => 'PT PalmTrade Escrow Indonesia',
                'swift_code' => 'CENAIDJA',
                'branch' => 'KCU Thamrin Jakarta',
                'currency' => 'USD',
                'instructions' => 'Gunakan kode referensi Order pada slip transfer bank.',
                'is_active' => true,
            ]
        );

        // Create a sample PDF placeholder on private disk for seeded documents
        Storage::disk('private')->put('documents/seeded/sample-certificate.pdf', "%PDF-1.4\n%PalmTrade Sample Export Document\n");

        // 5. Multi-Exporter Companies & Products
        $exportersData = [
            [
                'user' => [
                    'name' => 'Hendra Wijaya',
                    'email' => 'lampung@palmtrade.id',
                    'phone' => '+62 721 555 101',
                ],
                'business' => [
                    'business_name' => 'PT Palm Lampung',
                    'address' => 'Jl. Soekarno Hatta Km. 11, Panjang, Bandar Lampung',
                    'country' => 'Indonesia',
                    'business_type' => 'Producer & Exporter',
                    'legal_number' => 'NIB-9120001882911',
                    'business_email' => 'export@palmlampung.co.id',
                    'business_phone' => '+62 721 555 101',
                    'description' => 'Produsen dan eksportir terkemuka Crude Palm Oil dan Palm Kernel dari Sumatera bagian selatan dengan akses langsung Pelabuhan Panjang.',
                    'verification_status' => 'approved',
                ],
                'products' => [
                    [
                        'category' => 'Crude Palm Oil',
                        'name' => 'Crude Palm Oil (CPO) Lampung Grade A',
                        'sku' => 'PLM-CPO-001',
                        'description' => 'Crude Palm Oil mutu ekspor dari pabrik kelapa sawit terintegrasi di Lampung. Cocok untuk refinery minyak goreng dan industri oleokimia.',
                        'specifications' => ['FFA' => 'Max 4.5%', 'Moisture & Impurities' => 'Max 0.25%', 'DOBI' => 'Min 2.3', 'Iodine Value' => '50 - 55'],
                        'image' => 'images/products/crude-palm-oil.jpg',
                        'price' => 885.00,
                        'moq' => 100.00,
                        'production_capacity' => 8500.00,
                        'packaging' => 'Bulk Vessel / Flexibag 22 MT',
                        'target_countries' => 'India, China, Malaysia, Pakistan',
                    ],
                    [
                        'category' => 'Palm Kernel',
                        'name' => 'Indonesian Palm Kernel (PK) Premium',
                        'sku' => 'PLM-PK-002',
                        'description' => 'Inti sawit kering berkualitas tinggi dengan kadar minyak optimal untuk pengolahan Crude Palm Kernel Oil.',
                        'specifications' => ['Oil Content' => 'Min 47%', 'Moisture' => 'Max 7%', 'Shell & Dirt' => 'Max 6%'],
                        'image' => 'images/products/palm-kernel.jpg',
                        'price' => 540.00,
                        'moq' => 50.00,
                        'production_capacity' => 3000.00,
                        'packaging' => 'Bulk / PP Jumbo Bag 1 MT',
                        'target_countries' => 'Malaysia, Singapore, China, Vietnam',
                    ],
                ],
            ],
            [
                'user' => [
                    'name' => 'Rina Kusuma',
                    'email' => 'ivomas@palmtrade.id',
                    'phone' => '+62 21 5795 8822',
                ],
                'business' => [
                    'business_name' => 'PT Salim Ivomas Tbk',
                    'address' => 'Sudirman Plaza Indofood Tower, Jakarta Selatan & Pelabuhan Tanjung Priok',
                    'country' => 'Indonesia',
                    'business_type' => 'Refinery & Exporter',
                    'legal_number' => 'NIB-8120112233445',
                    'business_email' => 'trade@salimivomas.co.id',
                    'business_phone' => '+62 21 5795 8822',
                    'description' => 'Perusahaan agribisnis dan refinery terpadu yang mengekspor Refined Palm Oil berkualitas tinggi bersertifikat RSPO & Halal ke pasar global.',
                    'verification_status' => 'approved',
                ],
                'products' => [
                    [
                        'category' => 'Refined Palm Oil',
                        'name' => 'Refined Bleached Deodorized (RBD) Palm Oil',
                        'sku' => 'SIMP-RPO-001',
                        'description' => 'Refined Palm Oil murni hasil fraksinasi modern dengan warna cerah dan kestabilan oksidatif tinggi untuk industri makanan internasional.',
                        'specifications' => ['FFA (as Palmitic)' => 'Max 0.1%', 'Moisture & Impurities' => 'Max 0.1%', 'Colour (5.25" Lovibond)' => 'Max 3.0 Red', 'Cloud Point' => 'Max 10°C'],
                        'image' => 'images/products/refined-palm-oil.jpg',
                        'price' => 945.00,
                        'moq' => 100.00,
                        'production_capacity' => 12000.00,
                        'packaging' => 'Flexibag / Jerrycan / Steel Drum 190 kg',
                        'target_countries' => 'Netherlands, Germany, Singapore, UAE, USA',
                    ],
                ],
            ],
            [
                'user' => [
                    'name' => 'Ahmad Fauzi',
                    'email' => 'bumimadu@palmtrade.id',
                    'phone' => '+62 61 452 7700',
                ],
                'business' => [
                    'business_name' => 'PT Bumi Madu',
                    'address' => 'Jl. Pelabuhan Belawan No. 45, Medan, Sumatera Utara',
                    'country' => 'Indonesia',
                    'business_type' => 'Producer & Exporter',
                    'legal_number' => 'NIB-7120998811223',
                    'business_email' => 'sales@bumimadu.co.id',
                    'business_phone' => '+62 61 452 7700',
                    'description' => 'Eksportir komoditas terintegrasi di Belawan yang menyediakan Crude Palm Oil, Refined Palm Oil, dan Palm Kernel dengan inspeksi SGS/Sucofindo.',
                    'verification_status' => 'approved',
                ],
                'products' => [
                    [
                        'category' => 'Crude Palm Oil',
                        'name' => 'Sumatra Crude Palm Oil (CPO) Bulk Export',
                        'sku' => 'BM-CPO-001',
                        'description' => 'Pasokan CPO reguler dari Sumatera Utara melalui terminal curah Pelabuhan Belawan dengan jadwal pengapalan bulanan.',
                        'specifications' => ['FFA' => 'Max 5.0%', 'Moisture & Impurities' => 'Max 0.25%', 'Origin' => 'Sumatera Utara'],
<<<<<<< HEAD
                        'image' => 'images/products/crude-palm-oil.jpg',
=======
                        'image' => 'images/products/sumatra-cpo-bulk.jpg',
>>>>>>> e97a005 (update penampilan)
                        'price' => 875.00,
                        'moq' => 150.00,
                        'production_capacity' => 10000.00,
                        'packaging' => 'Bulk Vessel / ISO Tank',
                        'target_countries' => 'India, Pakistan, Bangladesh, China',
                    ],
                    [
                        'category' => 'Refined Palm Oil',
                        'name' => 'Bumi Madu RBD Palm Olein CP8',
                        'sku' => 'BM-RPO-002',
                        'description' => 'RBD Palm Olein mutu ekspor dengan kestabilan tinggi, siap kirim dalam flexibag atau drum.',
                        'specifications' => ['FFA' => 'Max 0.1%', 'Iodine Value' => 'Min 56', 'Cloud Point' => 'Max 8°C'],
<<<<<<< HEAD
                        'image' => 'images/products/refined-palm-oil.jpg',
=======
                        'image' => 'images/products/rbd-palm-olein-cp8.jpg',
>>>>>>> e97a005 (update penampilan)
                        'price' => 935.00,
                        'moq' => 80.00,
                        'production_capacity' => 6000.00,
                        'packaging' => 'Flexibag 21 MT / Drum',
                        'target_countries' => 'Singapore, Kenya, Egypt, Philippines',
                    ],
                    [
                        'category' => 'Palm Kernel',
                        'name' => 'Bumi Madu Crushed Palm Kernel',
                        'sku' => 'BM-PK-003',
                        'description' => 'Palm Kernel terklasifikasi untuk kebutuhan industri minyak inti sawit dan pakan ternak ekspor.',
                        'specifications' => ['Oil Content' => 'Min 46%', 'Moisture' => 'Max 7.5%'],
<<<<<<< HEAD
                        'image' => 'images/products/palm-kernel.jpg',
=======
                        'image' => 'images/products/crushed-palm-kernel.jpg',
>>>>>>> e97a005 (update penampilan)
                        'price' => 530.00,
                        'moq' => 50.00,
                        'production_capacity' => 4500.00,
                        'packaging' => 'Bulk / Jumbo Bag',
                        'target_countries' => 'China, Malaysia, South Korea',
                    ],
                ],
            ],
        ];

        foreach ($exportersData as $exp) {
            $user = User::query()->updateOrCreate(
                ['email' => $exp['user']['email']],
                [
                    'name' => $exp['user']['name'],
                    'password' => 'password',
                    'role' => 'exporter',
                    'country' => 'Indonesia',
                    'phone' => $exp['user']['phone'],
                    'company_name' => $exp['business']['business_name'],
                    'business_address' => $exp['business']['address'],
                    'status' => 'approved',
                    'email_verified_at' => now(),
                ]
            );

            $business = Business::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    ...$exp['business'],
                    'verified_by' => $admin->id,
                    'verified_at' => now(),
                ]
            );

            Document::query()->updateOrCreate(
                ['business_id' => $business->id, 'title' => 'NIB & Export License — '.$business->business_name],
                [
                    'uploaded_by' => $user->id,
                    'verified_by' => $admin->id,
                    'document_type' => 'NIB',
                    'file_path' => 'documents/seeded/sample-certificate.pdf',
                    'file_size' => 1024,
                    'is_public' => true,
                    'verification_status' => 'approved',
                    'verified_at' => now(),
                ]
            );

            foreach ($exp['products'] as $prod) {
                $category = $categories[$prod['category']];
                $product = Product::query()->updateOrCreate(
                    ['sku' => $prod['sku']],
                    [
                        'exporter_id' => $business->id,
                        'category_id' => $category->id,
                        'name' => $prod['name'],
                        'description' => $prod['description'],
                        'specifications' => $prod['specifications'],
                        'image' => $prod['image'],
                        'origin_country' => 'Indonesia',
                        'price' => $prod['price'],
                        'currency' => 'USD',
                        'price_unit' => 'MT',
                        'moq' => $prod['moq'],
                        'production_capacity' => $prod['production_capacity'],
                        'packaging' => $prod['packaging'],
                        'target_countries' => $prod['target_countries'],
                        'verification_status' => 'approved',
                        'verified_by' => $admin->id,
                        'verified_at' => now(),
                        'status' => 'approved',
                    ]
                );

                Document::query()->updateOrCreate(
                    ['product_id' => $product->id, 'title' => 'COA & Quality Sheet — '.$product->sku],
                    [
                        'uploaded_by' => $user->id,
                        'verified_by' => $admin->id,
                        'document_type' => 'COA',
                        'file_path' => 'documents/seeded/sample-certificate.pdf',
                        'file_size' => 1024,
                        'is_public' => true,
                        'verification_status' => 'approved',
                        'verified_at' => now(),
                    ]
                );
            }
        }

        // 6. Pending Exporter for Admin Verification Demo
        $pendingExpUser = User::query()->updateOrCreate(
            ['email' => 'pending.exporter@palmtrade.id'],
            [
                'name' => 'Darmawan Putra',
                'password' => 'password',
                'role' => 'exporter',
                'country' => 'Indonesia',
                'phone' => '+62 541 778 900',
                'company_name' => 'PT Sawit Borneo Jaya',
                'business_address' => 'Jl. Yos Sudarso No. 18, Balikpapan, Kalimantan Timur',
                'status' => 'pending',
                'email_verified_at' => now(),
            ]
        );

        $pendingBusiness = Business::query()->updateOrCreate(
            ['user_id' => $pendingExpUser->id],
            [
                'business_name' => 'PT Sawit Borneo Jaya',
                'address' => 'Jl. Yos Sudarso No. 18, Balikpapan, Kalimantan Timur',
                'country' => 'Indonesia',
                'business_type' => 'Palm Oil Exporter',
                'legal_number' => 'NIB-5544332211009',
                'business_email' => 'info@sawitborneo.co.id',
                'business_phone' => '+62 541 778 900',
                'description' => 'Perusahaan eksportir sawit Kalimantan Timur yang sedang dalam proses verifikasi legalitas.',
                'verification_status' => 'pending',
            ]
        );

        Document::query()->updateOrCreate(
            ['business_id' => $pendingBusiness->id, 'title' => 'NIB PT Sawit Borneo Jaya'],
            [
                'uploaded_by' => $pendingExpUser->id,
                'document_type' => 'NIB',
                'file_path' => 'documents/seeded/sample-certificate.pdf',
                'file_size' => 1024,
                'is_public' => false,
                'verification_status' => 'pending',
            ]
        );

        ActivityLogger::log('system.seeded', 'PalmTrade Multi-Exporter database seeded successfully.', $admin, [], $admin->id);
    }
}
