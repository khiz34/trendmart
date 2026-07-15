<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_profiles', function (Blueprint $table) {
            // Identity verification
            $table->string('cnic_number')->nullable()->after('status');
            $table->string('cnic_front_path')->nullable();
            $table->string('cnic_back_path')->nullable();

            // Audit trail for the pending/approved/banned status you already have
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();

            // Storefront niche tagging (you already have store_description for the bio)
            $table->string('niche_category')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn([
                'cnic_number',
                'cnic_front_path',
                'cnic_back_path',
                'verified_at',
                'rejection_reason',
                'niche_category',
            ]);
        });
    }
};