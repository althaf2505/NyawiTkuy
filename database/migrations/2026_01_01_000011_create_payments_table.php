<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->string('payment_number', 50)->unique();
            $table->string('payment_method', 80)->default('Manual Bank Transfer');
            $table->string('bank_name', 150);
            $table->string('account_name', 150);
            $table->string('reference_number', 150)->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->date('payment_date');
            $table->string('payment_proof');
            $table->text('notes')->nullable();
            $table->string('payment_status', 30)->default('waiting_verification')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'payment_status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE payments ADD CONSTRAINT payments_status_check CHECK (payment_status IN ('pending', 'waiting_verification', 'verified', 'rejected'))");
            DB::statement('ALTER TABLE payments ADD CONSTRAINT payments_amount_positive_check CHECK (amount > 0)');
            DB::statement("CREATE UNIQUE INDEX payments_one_verified_per_order ON payments (order_id) WHERE payment_status = 'verified'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
