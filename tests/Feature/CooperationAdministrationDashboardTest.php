<?php

namespace Tests\Feature;

use App\Exports\CooperationAdministrationExport;
use App\Http\Controllers\CooperationAdministrationController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CooperationAdministrationDashboardTest extends TestCase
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

        Schema::create('cooperation_administrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->json('items');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function test_dashboard_counts_kdkmp_documents_and_documents_per_district(): void
    {
        $this->seedDashboardData();

        $data = app(CooperationAdministrationController::class)->index()->getData();

        $this->assertSame(3, $data['totalCooperations']);
        $this->assertSame(2, $data['documentStats']['item_1']);
        $this->assertSame(2, $data['documentStats']['item_2']);
        $this->assertCount(2, $data['districtDocumentStats']);
        $this->assertSame('Polewali', $data['districtDocumentStats'][0]['name']);
        $this->assertSame(1, $data['districtDocumentStats'][0]['documents']['item_1']);
        $this->assertSame(1, $data['districtDocumentStats'][0]['documents']['item_2']);
        $this->assertSame('Wonomulyo', $data['districtDocumentStats'][1]['name']);
        $this->assertSame(1, $data['districtDocumentStats'][1]['documents']['item_1']);
        $this->assertSame(1, $data['districtDocumentStats'][1]['documents']['item_2']);
    }

    public function test_table_filters_by_district_and_chart_document_and_shows_document_statuses(): void
    {
        $this->seedDashboardData();

        $this->prepareAjaxTableRequest([
            'district_id' => '1',
            'document_type' => 'item_1',
        ]);

        $data = app(CooperationAdministrationController::class)->index()->getData(true);

        $this->assertCount(1, $data['data']);
        $this->assertSame('Polewali', $data['data'][0]['district_name']);
        $this->assertSame('KDMP A', $data['data'][0]['cooperation_name']);
        $this->assertStringContainsString('Ada', $data['data'][0]['item_1']);
        $this->assertStringContainsString('Belum', $data['data'][0]['item_2']);
    }

    public function test_table_sorts_by_kdkmp_and_document_columns(): void
    {
        $this->seedDashboardData();

        $this->prepareAjaxTableRequest([
            'district_id' => '1',
            'order' => [
                ['column' => '2', 'dir' => 'desc'],
            ],
        ]);
        $data = app(CooperationAdministrationController::class)->index()->getData(true);
        $this->assertSame('KDMP B', $data['data'][0]['cooperation_name']);
        $this->assertSame('KDMP A', $data['data'][1]['cooperation_name']);

        $this->prepareAjaxTableRequest([
            'district_id' => '1',
            'order' => [
                ['column' => '3', 'dir' => 'asc'],
            ],
        ]);
        $data = app(CooperationAdministrationController::class)->index()->getData(true);
        $this->assertSame('KDMP B', $data['data'][0]['cooperation_name']);
    }

    public function test_export_includes_district_village_and_document_statuses(): void
    {
        $this->seedDashboardData();

        $documentTypes = [
            'item_1' => 'Akta Pendirian',
            'item_2' => 'AHU',
        ];
        $export = new CooperationAdministrationExport($documentTypes, 1, 'item_1');
        $administration = $export->query()->firstOrFail();

        $this->assertSame([
            'ID',
            'Nama Kecamatan',
            'Nama Desa',
            'Nama KDKMP',
            'Akta Pendirian',
            'AHU',
        ], $export->headings());
        $this->assertSame([
            1,
            'Polewali',
            'Desa A',
            'KDMP A',
            'Ada',
            'Belum',
        ], $export->map($administration));
    }

    private function prepareAjaxTableRequest(array $parameters): void
    {
        $request = $this->app['request'];
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        $request->query->add(array_merge([
            'columns' => array_map(function ($name) {
                return [
                    'data' => $name,
                    'name' => $name,
                    'searchable' => $name !== 'action',
                    'orderable' => $name !== 'action',
                    'search' => ['value' => '', 'regex' => 'false'],
                ];
            }, ['id', 'district_name', 'cooperation_name', 'item_1', 'item_2', 'item_3', 'item_4', 'item_5', 'item_6', 'item_7', 'action']),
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
        DB::table('cooperation_administrations')->insert([
            [
                'cooperation_id' => 1,
                'items' => json_encode(['item_1' => true, 'item_2' => false]),
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
            [
                'cooperation_id' => 2,
                'items' => json_encode(['item_1' => false, 'item_2' => true]),
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
            [
                'cooperation_id' => 3,
                'items' => json_encode(['item_1' => true, 'item_2' => true]),
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
        ]);
    }
}
