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
        Schema::create('surat_jalan_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_jalan_id')
                ->unique()
                ->constrained('surat_jalans')
                ->cascadeOnDelete();

            $table->enum('code_type', ['QR', 'BARCODE'])->default('QR');
            $table->string('code_value', 120)->unique();
            $table->char('payload_hash', 64)->nullable();

            $table->foreignId('generated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('generated_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_jalan_codes');
    }
};
