<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ward_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('transfer_number')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admission_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('from_facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->foreignId('from_ward_id')->constrained('wards')->cascadeOnDelete();
            $table->foreignId('from_bed_id')->nullable()->constrained('beds')->nullOnDelete();
            $table->foreignId('to_ward_id')->constrained('wards')->cascadeOnDelete();
            $table->foreignId('to_bed_id')->nullable()->constrained('beds')->nullOnDelete();
            $table->string('priority')->default('routine');
            $table->string('status')->default('requested');
            $table->text('reason');
            $table->text('decline_reason')->nullable();
            $table->text('info_request')->nullable();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('accepted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('declined_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('requested_at');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('declined_at')->nullable();
            $table->timestamp('departed_at')->nullable();
            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['to_ward_id', 'status']);
            $table->index(['from_ward_id', 'status']);
            $table->index('priority');
        });

        Schema::create('clinical_handovers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ward_transfer_id')->constrained()->cascadeOnDelete();
            $table->text('current_condition')->nullable();
            $table->text('reason_for_transfer')->nullable();
            $table->text('important_observations')->nullable();
            $table->text('medication_interventions')->nullable();
            $table->text('special_requirements')->nullable();
            $table->text('risks')->nullable();
            $table->text('receiving_instructions')->nullable();
            $table->text('situation')->nullable();
            $table->text('background')->nullable();
            $table->text('assessment')->nullable();
            $table->text('recommendation')->nullable();
            $table->timestamps();
        });

        Schema::create('transfer_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ward_transfer_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('changed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfer_status_histories');
        Schema::dropIfExists('clinical_handovers');
        Schema::dropIfExists('ward_transfers');
    }
};
