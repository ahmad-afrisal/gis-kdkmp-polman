<?php

namespace Tests\Feature;

use App\Http\Controllers\CooperativeReferenceValueController;
use App\Http\Requests\ExistingCooperativeStoreRequest;
use App\Models\CooperativeReferenceValue;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class CooperativeReferenceValueTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('existing_cooperatives', function (Blueprint $table) {
            $table->id();
            $table->string('form_of_cooperative');
            $table->string('type_of_cooperative');
            $table->string('management_model');
            $table->string('cooperative_group');
            $table->softDeletes();
            $table->timestamps();
        });

        $migration = require base_path('database/migrations/2026_12_21_000001_create_cooperative_reference_values_table.php');
        $migration->up();
    }

    public function test_master_values_can_be_created_updated_and_deleted(): void
    {
        $controller = new CooperativeReferenceValueController();
        $controller->store(Request::create('/', 'POST', [
            'category' => 'type_of_cooperative',
            'name' => 'Konsumen',
        ]));

        $value = CooperativeReferenceValue::where('category', 'type_of_cooperative')
            ->where('name', 'Konsumen')
            ->firstOrFail();

        DB::table('existing_cooperatives')->insert([
            'form_of_cooperative' => 'Primer',
            'type_of_cooperative' => 'Konsumen',
            'management_model' => 'Syariah',
            'cooperative_group' => 'Kelompok A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $controller->update(Request::create('/', 'PUT', [
            'name' => 'Konsumen Baru',
        ]), $value);

        $this->assertSame('Konsumen Baru', DB::table('cooperative_reference_values')
            ->where('id', $value->id)->value('name'));
        $this->assertSame('Konsumen Baru', DB::table('existing_cooperatives')
            ->value('type_of_cooperative'));

        DB::table('existing_cooperatives')->delete();
        $controller->destroy($value->fresh());

        $this->assertNull(DB::table('cooperative_reference_values')->where('id', $value->id)->first());
    }

    public function test_used_master_value_cannot_be_deleted(): void
    {
        $value = CooperativeReferenceValue::create([
            'category' => 'cooperative_group',
            'name' => 'Kelompok A',
        ]);
        DB::table('existing_cooperatives')->insert([
            'form_of_cooperative' => 'Primer',
            'type_of_cooperative' => 'Konsumen',
            'management_model' => 'Syariah',
            'cooperative_group' => 'Kelompok A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        app(CooperativeReferenceValueController::class)->destroy($value);

        $this->assertDatabaseHas('cooperative_reference_values', ['id' => $value->id]);
    }

    public function test_existing_cooperative_fields_accept_only_values_from_their_master_category(): void
    {
        CooperativeReferenceValue::create([
            'category' => 'type_of_cooperative',
            'name' => 'Konsumen',
        ]);
        CooperativeReferenceValue::create([
            'category' => 'cooperative_group',
            'name' => 'Kelompok A',
        ]);

        $rules = (new ExistingCooperativeStoreRequest())->rules();
        $masterRules = array_intersect_key($rules, array_flip([
            'form_of_cooperative',
            'type_of_cooperative',
            'management_model',
            'cooperative_group',
        ]));

        $valid = [
            'form_of_cooperative' => 'Primer',
            'type_of_cooperative' => 'Konsumen',
            'management_model' => 'Syariah',
            'cooperative_group' => 'Kelompok A',
        ];

        $this->assertFalse(Validator::make($valid, $masterRules)->fails());
        $valid['type_of_cooperative'] = 'Primer';
        $this->assertTrue(Validator::make($valid, $masterRules)->fails());
    }

    public function test_migration_backfills_existing_values_for_master_lists(): void
    {
        DB::table('existing_cooperatives')->insert([
            'form_of_cooperative' => 'Sekunder',
            'type_of_cooperative' => 'Produsen',
            'management_model' => 'Syariah',
            'cooperative_group' => 'Kelompok B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::dropIfExists('cooperative_reference_values');
        $migration = require base_path('database/migrations/2026_12_21_000001_create_cooperative_reference_values_table.php');
        $migration->up();

        foreach ([
            ['form_of_cooperative', 'Sekunder'],
            ['type_of_cooperative', 'Produsen'],
            ['management_model', 'Syariah'],
            ['cooperative_group', 'Kelompok B'],
        ] as [$category, $name]) {
            $this->assertDatabaseHas('cooperative_reference_values', [
                'category' => $category,
                'name' => $name,
            ]);
        }
    }
}
