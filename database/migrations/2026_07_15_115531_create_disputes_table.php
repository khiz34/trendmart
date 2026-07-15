<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disputes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('raised_by')->constrained('users')->cascadeOnDelete(); // buyer
            $table->foreignId('assigned_admin_id')->nullable()
                ->constrained('users')->nullOnDelete();

            $table->enum('type', [
                'item_not_received',
                'item_damaged',
                'item_not_as_described',
                'wrong_item',
                'refund_request',
                'other',
            ]);

            $table->enum('status', [
                'open',
                'awaiting_vendor',
                'awaiting_buyer',
                'under_review',
                'resolved',
                'rejected',
            ])->default('open');

            $table->text('description');
            $table->json('evidence_photo_paths')->nullable();

            $table->text('resolution_notes')->nullable();
            $table->enum('resolution_type', [
                'full_refund',
                'partial_refund',
                'replacement',
                'no_action',
            ])->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();

            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['vendor_id', 'status']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};