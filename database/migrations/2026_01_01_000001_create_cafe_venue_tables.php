<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('master_area_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('master_facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cafes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('master_categories')->nullOnDelete();
            $table->string('name');
            $table->string('branch_name')->nullable();
            $table->string('district');
            $table->string('address');
            $table->decimal('distance_km', 5, 2)->default(1.0);
            $table->string('phone', 30);
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_account_holder')->nullable();
            $table->string('operating_hours')->default('09.00–22.00');
            $table->text('venue_rules')->nullable();
            $table->text('refund_policy')->nullable();
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('cover_theme')->default(0);
            $table->string('photo_path')->nullable();
            $table->string('verification_status', 30)->default('pending')->index();
            $table->text('verification_note')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('venue_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cafe_id')->constrained('cafes')->cascadeOnDelete();
            $table->foreignId('area_type_id')->nullable()->constrained('master_area_types')->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('capacity');
            $table->unsignedBigInteger('base_price');
            $table->string('cooperation_scheme', 40)->default('sewa');
            $table->string('cooperation_label')->default('Sewa');
            $table->unsignedBigInteger('minimum_spend')->default(0);
            $table->unsignedTinyInteger('dp_percentage')->default(30);
            $table->unsignedInteger('dp_deadline_hours')->default(48);
            $table->string('operating_hours')->nullable();
            $table->json('facilities')->nullable();
            $table->unsignedTinyInteger('illustration_kind')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cafe_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cafe_id')->constrained('cafes')->cascadeOnDelete();
            $table->string('name');
            $table->string('category', 50)->default('Makanan & Minuman');
            $table->unsignedBigInteger('price');
            $table->string('description')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::create('area_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_area_id')->constrained('venue_areas')->cascadeOnDelete();
            $table->date('blocked_date')->index();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 40)->unique();
            $table->foreignId('venue_area_id')->constrained('venue_areas')->cascadeOnDelete();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $table->string('organizer_name');
            $table->string('event_name');
            $table->string('event_type', 40);
            $table->date('event_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('estimated_participants');
            $table->text('needed_facilities')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('total_amount');
            $table->unsignedBigInteger('dp_amount');
            $table->dateTime('dp_deadline')->nullable();
            $table->string('status', 40)->default('menunggu_persetujuan')->index();
            $table->string('payment_status', 40)->default('belum_bayar')->index();
            $table->text('rejection_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->string('refund_status', 30)->nullable();
            $table->unsignedBigInteger('refund_amount')->default(0);
            $table->text('refund_note')->nullable();
            $table->string('refund_proof_path')->nullable();
            $table->dateTime('refunded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('sender_bank')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('proof_path');
            $table->string('status', 30)->default('menunggu_verifikasi');
            $table->text('verification_note')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->foreignId('venue_area_id')->constrained('venue_areas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('reviewer_name');
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->boolean('is_visible')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('venue_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_area_id')->constrained('venue_areas')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('sender_name');
            $table->text('message');
            $table->text('reply')->nullable();
            $table->foreignId('replied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('replied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('proposal_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 60)->default('Umum');
            $table->string('description')->nullable();
            $table->longText('content');
            $table->string('file_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('platform_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->foreignId('cafe_id')->nullable()->constrained('cafes')->nullOnDelete();
            $table->string('subject');
            $table->text('description');
            $table->string('status', 30)->default('baru')->index();
            $table->text('admin_note')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('handled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->string('type', 30)->default('info');
            $table->string('action_url')->nullable();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name');
            $table->string('actor_role', 30);
            $table->string('action', 80)->index();
            $table->string('target_type', 80);
            $table->unsignedBigInteger('target_id')->nullable();
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('platform_reports');
        Schema::dropIfExists('proposal_templates');
        Schema::dropIfExists('venue_messages');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('booking_payments');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('area_blocks');
        Schema::dropIfExists('cafe_menus');
        Schema::dropIfExists('venue_areas');
        Schema::dropIfExists('cafes');
        Schema::dropIfExists('master_facilities');
        Schema::dropIfExists('master_area_types');
        Schema::dropIfExists('master_categories');
    }
};
