<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exporter_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku', 100)->unique();
            $table->text('description');
            $table->json('specifications')->nullable();
            $table->string('image')->nullable();
            $table->string('origin_country', 100)->default('Indonesia')->index();
            $table->decimal('price', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('price_unit', 30)->default('MT');
            $table->decimal('moq', 15, 2);
            $table->decimal('production_capacity', 15, 2)->nullable();
            $table->string('packaging')->nullable();
            $table->text('target_countries')->nullable();
            $table->string('verification_status', 30)->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['exporter_id', 'status']);
            $table->index(['category_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE products ADD CONSTRAINT products_verification_status_check CHECK (verification_status IN ('pending', 'approved', 'rejected'))");
            DB::statement("ALTER TABLE products ADD CONSTRAINT products_status_check CHECK (status IN ('pending', 'approved', 'rejected', 'inactive'))");
            DB::statement('ALTER TABLE products ADD CONSTRAINT products_price_positive_check CHECK (price > 0)');
            DB::statement('ALTER TABLE products ADD CONSTRAINT products_moq_positive_check CHECK (moq > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
