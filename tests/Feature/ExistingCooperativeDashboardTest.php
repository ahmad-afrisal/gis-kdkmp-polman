<?php

namespace Tests\Feature;

use App\Http\Controllers\ExistingCooperativeController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExistingCooperativeDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->softDeletes();
        });

        Schema::create('existing_cooperatives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->string('form_of_cooperative');
            $table->string('type_of_cooperative');
            $table->string('management_model');
            $table->string('cooperative_group');
            $table->unsignedInteger('number_of_members');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function test_dashboard_aggregates_totals_breakdowns_and_districts(): void
    {
        DB::table('districts')->insert([
            ['id' => 1, 'name' => 'Polewali'],
            ['id' => 2, 'name' => 'Wonomulyo'],
        ]);
        DB::table('existing_cooperatives')->insert([
            [
                'district_id' => 1,
                'form_of_cooperative' => 'Primer',
                'type_of_cooperative' => 'Konsumen',
                'management_model' => 'Konvensional',
                'cooperative_group' => 'Kelompok A',
                'number_of_members' => 10,
                'latitude' => -3.4,
                'longitude' => 119.3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'district_id' => 2,
                'form_of_cooperative' => 'Sekunder',
                'type_of_cooperative' => 'Produsen',
                'management_model' => 'Syariah',
                'cooperative_group' => 'Kelompok B',
                'number_of_members' => 5,
                'latitude' => null,
                'longitude' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $view = app(ExistingCooperativeController::class)->index();
        $data = $view->getData();

        $this->assertSame(2, $data['totalCooperatives']);
        $this->assertSame(15, $data['totalMembers']);
        $this->assertSame(1, $data['mappedCooperatives']);
        $this->assertCount(2, $data['districtStats']);
        $this->assertSame('Polewali', $data['districtStats']->first()['district_name']);
        $this->assertSame('Konsumen', $data['breakdowns']['type_of_cooperative']['items'][0]['label']);
        $this->assertSame([
            [
                'district_id' => 1,
                'label' => 'Konsumen',
                'count' => 1,
            ],
            [
                'district_id' => 2,
                'label' => 'Produsen',
                'count' => 1,
            ],
        ], $data['districtBreakdowns']['type_of_cooperative']);
    }
}
