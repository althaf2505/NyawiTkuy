<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('business_name');
            $table->string('slug')->unique();
            $table->text('address');
            $table->string('country', 100)->default('Indonesia')->index();
            $table->string('business_type', 100)->default('Palm Oil Exporter');
            $table->string('legal_number', 120)->nullable();
            $table->string('business_email')->nullable();
            $table->string('business_phone', 50)->nullable();
            $table->string('website')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('verification_status', 30)->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE businesses ADD CONSTRAINT businesses_verification_status_check CHECK (verification_status IN ('pending', 'approved', 'rejected', 'suspended'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
