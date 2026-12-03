<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('inquiry_number', 50)->unique();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exporter_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('quantity', 15, 2);
            $table->string('unit', 30)->default('MT');
            $table->string('destination_country', 100)->index();
            $table->string('destination_port')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamps();

            $table->index(['buyer_id', 'status']);
            $table->index(['exporter_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE inquiries ADD CONSTRAINT inquiries_status_check CHECK (status IN ('pending', 'responded', 'negotiating', 'accepted', 'rejected', 'closed'))");
            DB::statement('ALTER TABLE inquiries ADD CONSTRAINT inquiries_quantity_positive_check CHECK (quantity > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
