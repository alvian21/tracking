<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_jalan_id')
                ->constrained('surat_jalans')
                ->cascadeOnDelete();

            $table->foreignId('scanned_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('event_time')->useCurrent();

            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->decimal('accuracy_m', 10, 2)->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->string('network_type', 30)->nullable();
            $table->string('geo_provider', 30)->nullable();

            $table->boolean('is_fake_gps_suspected')->default(false);
            $table->string('suspicion_reason', 255)->nullable();
            $table->timestamps();

            $table->index(['surat_jalan_id', 'event_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
