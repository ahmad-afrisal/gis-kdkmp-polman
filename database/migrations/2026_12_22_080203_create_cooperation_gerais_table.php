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
        Schema::create('cooperation_gerais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cooperation_id')->unique()->constrained('cooperations')->cascadeOnDelete();
            $table->enum('development_status', [
                'belum_terbangun',
                'proses_pembangunan',
                'telah_terbangun',
            ]);
            $table->decimal('developer_progress', 5, 2)->nullable();
            $table->decimal('field_progress', 5, 2)->nullable();
            $table->enum('gerai_status', [
                'belum_ada',
                'belum_buka',
                'operasional',
            ]);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cooperation_gerais');
    }
};
