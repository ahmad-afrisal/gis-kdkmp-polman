<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const SOURCE_FIELDS = [
        'form_of_cooperative' => 'form_of_cooperative',
        'type_of_cooperative' => 'type_of_cooperative',
        'management_model' => 'management_model',
        'cooperative_group' => 'cooperative_group',
    ];

    public function up(): void
    {
        Schema::create('cooperative_reference_values', function (Blueprint $table) {
            $table->id();
            $table->string('category', 64);
            $table->string('name');
            $table->timestamps();
            $table->unique(['category', 'name']);
        });

        $timestamp = now();
        $defaults = [
            'form_of_cooperative' => ['Primer', 'Sekunder'],
            'management_model' => ['Konvensional', 'Syariah'],
        ];

        foreach (self::SOURCE_FIELDS as $category => $field) {
            $names = DB::table('existing_cooperatives')
                ->whereNotNull($field)
                ->distinct()
                ->pluck($field)
                ->all();

            foreach ($defaults[$category] ?? [] as $name) {
                $names[] = $name;
            }

            $rows = collect($names)
                ->map(fn ($name) => (string) $name)
                ->filter(fn ($name) => trim($name) !== '')
                ->unique()
                ->map(fn ($name) => [
                    'category' => $category,
                    'name' => $name,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ])
                ->all();

            if ($rows !== []) {
                DB::table('cooperative_reference_values')->insertOrIgnore($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cooperative_reference_values');
    }
};
