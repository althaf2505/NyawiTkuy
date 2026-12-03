<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('document_type', 100);
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('status', 30)->default('uploaded');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'document_type']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE order_documents ADD CONSTRAINT order_documents_status_check CHECK (status IN ('uploaded', 'verified', 'rejected'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_documents');
    }
};
