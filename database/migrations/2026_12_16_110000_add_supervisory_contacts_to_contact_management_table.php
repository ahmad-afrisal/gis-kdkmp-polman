<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_management', function (Blueprint $table) {
            $table->string('head_supervisory_board_name')->nullable();
            $table->string('head_supervisory_board_phone_number')->nullable();
            $table->string('member_supervisory_board_i_name')->nullable();
            $table->string('member_supervisory_board_i_phone_number')->nullable();
            $table->string('member_supervisory_board_ii_name')->nullable();
            $table->string('member_supervisory_board_ii_phone_number')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('contact_management', function (Blueprint $table) {
            $table->dropColumn([
                'head_supervisory_board_name',
                'head_supervisory_board_phone_number',
                'member_supervisory_board_i_name',
                'member_supervisory_board_i_phone_number',
                'member_supervisory_board_ii_name',
                'member_supervisory_board_ii_phone_number',
            ]);
        });
    }
};
