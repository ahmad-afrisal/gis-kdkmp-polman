<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cooperations', function (Blueprint $table) {
            $table->integer('principal_saving')->nullable()->change();
            $table->integer('mandatory_saving')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('cooperations')->whereNull('principal_saving')->update(['principal_saving' => 0]);
        DB::table('cooperations')->whereNull('mandatory_saving')->update(['mandatory_saving' => 0]);

        Schema::table('cooperations', function (Blueprint $table) {
            $table->integer('principal_saving')->nullable(false)->change();
            $table->integer('mandatory_saving')->nullable(false)->change();
        });
    }
};
