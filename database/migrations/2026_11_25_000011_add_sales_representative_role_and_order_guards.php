<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Laravel's enum is represented as a constrained varchar on PostgreSQL.
        // Converting to an unconstrained string preserves every existing role and
        // supports the additional application-controlled role on PostgreSQL 14.
        if (DB::getDriverName() === 'pgsql') {
            // The original enum creates a PostgreSQL CHECK constraint. Drop only
            // the role constraint, preserving all unrelated user constraints.
            $constraints = DB::select("select conname from pg_constraint where conrelid = 'users'::regclass and contype = 'c' and pg_get_constraintdef(oid) like '%role%'");
            foreach ($constraints as $constraint) {
                $name = '"'.str_replace('"', '""', $constraint->conname).'"';
                DB::statement('alter table users drop constraint '.$name);
            }
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 30)->default('buyer')->change();
            $table->boolean('is_active')->default(true)->index();
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->unique('quotation_id', 'orders_quotation_id_unique');
            $table->unique('quotation_offer_id', 'orders_quotation_offer_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropUnique('orders_quotation_id_unique');
            $table->dropUnique('orders_quotation_offer_id_unique');
        });
    }
};
