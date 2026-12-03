<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('inquiry_id')->unique()->constrained('inquiries')->cascadeOnDelete();
            $table->foreignId('negotiation_id')->nullable()->unique()->constrained('negotiations')->nullOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exporter_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('quantity', 15, 2);
            $table->string('unit', 30)->default('MT');
            $table->decimal('agreed_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('trade_terms', 50)->nullable();
            $table->string('payment_terms', 255)->nullable();
            $table->string('destination_country', 100);
            $table->string('destination_port')->nullable();
            $table->string('status', 30)->default('pending_payment')->index();
            $table->timestamps();

            $table->index(['buyer_id', 'status']);
            $table->index(['exporter_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_status_check CHECK (status IN ('pending_payment', 'payment_review', 'processing', 'shipped', 'completed', 'cancelled'))");
            DB::statement('ALTER TABLE orders ADD CONSTRAINT orders_quantity_positive_check CHECK (quantity > 0)');
            DB::statement('ALTER TABLE orders ADD CONSTRAINT orders_total_positive_check CHECK (total_price > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
