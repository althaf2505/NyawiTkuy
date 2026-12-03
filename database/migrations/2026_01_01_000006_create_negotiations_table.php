<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('negotiations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inquiry_id')->constrained('inquiries')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('sender_role', 20);
            $table->unsignedInteger('version')->default(1);
            $table->text('message')->nullable();
            $table->decimal('proposed_price', 15, 2);
            $table->decimal('proposed_quantity', 15, 2);
            $table->decimal('total_amount', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('trade_terms', 50)->nullable();
            $table->string('payment_terms', 255)->nullable();
            $table->date('valid_until')->nullable();
            $table->string('status', 30)->default('sent')->index();
            $table->timestamps();

            $table->index(['inquiry_id', 'version']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE negotiations ADD CONSTRAINT negotiations_sender_role_check CHECK (sender_role IN ('exporter', 'buyer'))");
            DB::statement("ALTER TABLE negotiations ADD CONSTRAINT negotiations_status_check CHECK (status IN ('sent', 'countered', 'accepted', 'rejected', 'superseded', 'expired'))");
            DB::statement('ALTER TABLE negotiations ADD CONSTRAINT negotiations_price_positive_check CHECK (proposed_price > 0)');
            DB::statement('ALTER TABLE negotiations ADD CONSTRAINT negotiations_quantity_positive_check CHECK (proposed_quantity > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('negotiations');
    }
};
