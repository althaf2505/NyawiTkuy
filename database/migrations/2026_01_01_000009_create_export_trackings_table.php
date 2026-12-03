<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('export_trackings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('users')->cascadeOnDelete();
            $table->string('status', 40)->index();
            $table->string('location');
            $table->string('carrier')->nullable();
            $table->string('tracking_reference')->nullable();
            $table->date('estimated_arrival')->nullable();
            $table->text('description');
            $table->timestamp('tracking_date')->index();
            $table->timestamps();

            $table->index(['order_id', 'tracking_date']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE export_trackings ADD CONSTRAINT export_trackings_status_check CHECK (status IN ('processing', 'customs_clearance', 'ready_to_ship', 'shipped', 'in_transit', 'arrived', 'completed'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('export_trackings');
    }
};
