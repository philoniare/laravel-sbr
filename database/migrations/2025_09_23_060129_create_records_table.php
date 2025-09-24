<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('records', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('Approved');
            $table->string('okpo')->index();
            $table->string('oked')->nullable();
            $table->string('business_address_flat')->nullable();
            $table->string('name');
            $table->timestamp('approved_at')->nullable();

            // Detail panel fields
            $table->string('send_id')->nullable();
            $table->date('send_date')->nullable();
            $table->string('subject_full_name')->nullable();
            $table->string('subject_short_name')->nullable();
            $table->string('organization_legal_form')->nullable();
            $table->string('ownership_form')->nullable();
            $table->string('tax_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('records');
    }
};
