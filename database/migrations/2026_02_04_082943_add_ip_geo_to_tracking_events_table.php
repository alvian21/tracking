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
        Schema::table('tracking_events', function (Blueprint $table) {
            $table->decimal('ip_lat', 10, 7)->after('ip_address')->nullable();
            $table->decimal('ip_lng', 10, 7)->after('ip_lat')->nullable();
            $table->decimal('distance_km', 10, 2)->after('ip_lng')->nullable();
            $table->string('city', 100)->after('distance_km')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tracking_events', function (Blueprint $table) {
            $table->dropColumn(['ip_lat', 'ip_lng', 'distance_km', 'city']);
        });
    }
};
