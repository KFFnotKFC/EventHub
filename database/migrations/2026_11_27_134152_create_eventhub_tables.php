<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Profil penyelenggara
        Schema::create('organizer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()->constrained('users');
            $table->string('organization_name');
            $table->enum('organization_type', [
                'internal', 'external'
            ]);
            $table->text('description')->nullable();
            $table->string('contact_person');
            $table->string('contact_phone', 20);
            $table->enum('verification_status', [
                'pending', 'verified', 'rejected'
            ])->default('pending');
            $table->timestamps();
        });

        // 2. Kategori event
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 3. Data event
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organizer_id')
                ->constrained('users');

            $table->foreignId('category_id')
                ->constrained('categories');

            $table->string('title');
            $table->text('description');
            $table->string('poster')->nullable();
            $table->string('location');

            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->dateTime('registration_deadline');

            $table->unsignedInteger('quota');

            $table->decimal('price', 12, 2)
                ->default(0);

            $table->boolean('has_certificate')
                ->default(true);

            $table->enum('status', [
                'draft',
                'pending',
                'revision',
                'approved',
                'rejected',
                'published',
                'completed',
                'cancelled'
            ])->default('draft');

            $table->text('admin_notes')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Target peserta event
        Schema::create('event_audiences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained('events')
                ->cascadeOnDelete();

            $table->enum('participant_type', [
                'mahasiswa',
                'dosen',
                'staff',
                'umum'
            ]);

            $table->unique([
                'event_id', 'participant_type'
            ]);

            $table->timestamps();
        });

        // 5. Pendaftaran peserta
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained('events');

            $table->foreignId('user_id')
                ->constrained('users');

            $table->string('registration_code')->unique();

            $table->enum('status', [
                'pending_payment',
                'pending_verification',
                'confirmed',
                'cancelled'
            ])->default('pending_payment');

            $table->enum('attendance_status', [
                'pending',
                'present',
                'absent'
            ])->default('pending');

            $table->timestamp('registered_at')->useCurrent();

            $table->unique(['event_id', 'user_id']);

            $table->timestamps();
        });

        // 6. Pembayaran
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('registration_id')
                ->unique()
                ->constrained('registrations');

            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->nullable();
            $table->string('payment_proof')->nullable();

            $table->enum('status', [
                'pending',
                'verified',
                'rejected'
            ])->default('pending');

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('verification_notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
        });

        // 7. Sertifikat
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('registration_id')
                ->unique()
                ->constrained('registrations');

            $table->string('certificate_number')->unique();
            $table->string('certificate_file')->nullable();
            $table->timestamp('issued_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('event_audiences');
        Schema::dropIfExists('events');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('organizer_profiles');
    }
};