<?php

namespace Tests\Feature;

use App\Http\Controllers\CooperationSarprasController;
use App\Support\CooperationCatalog;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CooperationSarprasDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->softDeletes();
        });

        Schema::create('villages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('district_id');
            $table->softDeletes();
        });

        Schema::create('cooperations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('village_id');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cooperation_sarpras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->json('items');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function test_dashboard_summarizes_recording_availability_and_district_breakdowns(): void
    {
        $this->seedDashboardData();

        $data = app(CooperationSarprasController::class)->index()->getData();

        $this->assertSame(3, $data['sarprasStatistics']['total_cooperations']);
        $this->assertSame(2, $data['sarprasStatistics']['recorded_sarpras']);
        $this->assertSame(1, $data['sarprasStatistics']['unrecorded_sarpras']);
        $this->assertSame(2, $data['sarprasStatistics']['available_count']);
        $this->assertSame(3.3, $data['sarprasStatistics']['availability_percentage']);
        $this->assertSame(1, $data['sarprasStatistics']['item_stats']['item_1']['available']);
        $this->assertSame(1, $data['sarprasStatistics']['item_stats']['item_1']['unavailable']);
        $this->assertSame('Polewali', $data['districtSarprasStatistics'][0]['name']);
        $this->assertSame(2, $data['districtSarprasStatistics'][0]['recorded_sarpras']);
        $this->assertSame('Wonomulyo', $data['districtSarprasStatistics'][1]['name']);
        $this->assertSame(1, $data['districtSarprasStatistics'][1]['unrecorded_sarpras']);
    }

    public function test_table_uses_datatables_ordering_without_custom_filters(): void
    {
        $this->seedDashboardData();
        $this->prepareAjaxTableRequest([
            'district_id' => '1',
            'item' => 'item_1',
            'status' => '1',
            'order' => [
                ['column' => '0', 'dir' => 'desc'],
            ],
        ]);

        $data = app(CooperationSarprasController::class)->index()->getData(true);

        $this->assertCount(2, $data['data']);
        $this->assertSame(
            ['KDMP B', 'KDMP A'],
            array_column($data['data'], 'cooperation_name')
        );
    }

    private function prepareAjaxTableRequest(array $parameters): void
    {
        $request = $this->app['request'];
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        $request->query->add(array_merge([
            'columns' => array_map(fn ($name) => [
                'data' => $name,
                'name' => $name,
                'searchable' => $name !== 'action',
                'orderable' => $name !== 'action',
                'search' => ['value' => '', 'regex' => 'false'],
            ], ['id', 'cooperation_name', 'district_name', 'available_count', 'action']),
        ], $parameters));
    }

    private function seedDashboardData(): void
    {
        DB::table('districts')->insert([
            ['id' => 1, 'name' => 'Polewali', 'deleted_at' => null],
            ['id' => 2, 'name' => 'Wonomulyo', 'deleted_at' => null],
        ]);
        DB::table('villages')->insert([
            ['id' => 1, 'name' => 'Desa A', 'district_id' => 1, 'deleted_at' => null],
            ['id' => 2, 'name' => 'Desa B', 'district_id' => 2, 'deleted_at' => null],
        ]);
        DB::table('cooperations')->insert([
            ['id' => 1, 'name' => 'KDMP A', 'village_id' => 1, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 2, 'name' => 'KDMP B', 'village_id' => 1, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 3, 'name' => 'KDMP C', 'village_id' => 2, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
        ]);

        $availableItems = array_fill_keys(array_keys(CooperationCatalog::sarprasItems()), false);
        $availableItems['item_1'] = true;
        $otherAvailableItems = array_fill_keys(array_keys(CooperationCatalog::sarprasItems()), false);
        $otherAvailableItems['item_2'] = true;
        DB::table('cooperation_sarpras')->insert([
            [
                'cooperation_id' => 1,
                'items' => json_encode($availableItems),
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
            [
                'cooperation_id' => 2,
                'items' => json_encode($otherAvailableItems),
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
        ]);
    }
}
