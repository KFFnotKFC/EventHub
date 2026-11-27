<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'admin',
                'organizer',
                'participant'
            ])->default('participant');

            $table->enum('participant_type', [
                'mahasiswa',
                'dosen',
                'staff',
                'umum'
            ])->nullable();

            $table->string('identity_number')->nullable();

            $table->string('phone', 20)->nullable();

            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'participant_type',
                'identity_number',
                'phone',
                'is_active'
            ]);
        });
    }
};