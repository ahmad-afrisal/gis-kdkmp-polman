<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->renameStatus('Tidak Sehat', 'Tidak Aktif');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->renameStatus('Tidak Aktif', 'Tidak Sehat');
    }

    private function renameStatus(string $from, string $to): void
    {
        $hasSource = DB::table('cooperative_statuses')->where('name', $from)->exists();
        $hasTarget = DB::table('cooperative_statuses')->where('name', $to)->exists();

        if (!$hasSource) {
            return;
        }

        if ($hasTarget) {
            throw new \RuntimeException(
                "Cannot rename cooperative status '{$from}' because '{$to}' already exists."
            );
        }

        DB::table('cooperative_statuses')
            ->where('name', $from)
            ->update(['name' => $to]);
    }
};
