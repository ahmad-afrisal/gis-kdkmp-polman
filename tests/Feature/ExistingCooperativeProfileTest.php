<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExistingCooperativeProfileTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('cooperative_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('business_activities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->softDeletes();
        });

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

        Schema::create('existing_cooperatives', function (Blueprint $table) {
            $table->id();
            $table->string('nik');
            $table->string('name');
            $table->string('legal_entity_number');
            $table->string('form_of_cooperative');
            $table->string('type_of_cooperative');
            $table->string('management_model');
            $table->unsignedBigInteger('cooperative_status_id');
            $table->unsignedBigInteger('business_activity_id');
            $table->string('cooperative_group');
            $table->unsignedBigInteger('district_id');
            $table->unsignedBigInteger('village_id');
            $table->text('address');
            $table->string('postal_code');
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->integer('number_of_members');
            $table->string('chairperson_name')->nullable();
            $table->string('secretary_name')->nullable();
            $table->string('treasurer_name')->nullable();
            $table->string('vice_chairperson_membership_name')->nullable();
            $table->string('vice_chairperson_business_operations_name')->nullable();
            $table->string('head_supervisory_board_name')->nullable();
            $table->string('member_supervisory_board_i_name')->nullable();
            $table->string('member_supervisory_board_ii_name')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('existing_cooperative_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('existing_cooperative_id');
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('rats', function (Blueprint $table) {
            $table->id();
            $table->string('cooperative_type');
            $table->unsignedBigInteger('cooperative_id');
            $table->date('rat_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function test_existing_cooperative_profile_is_public_and_shows_cooperative_details(): void
    {
        DB::table('cooperative_statuses')->insert(['id' => 1, 'name' => 'Aktif']);
        DB::table('business_activities')->insert(['id' => 1, 'name' => 'Perdagangan']);
        DB::table('districts')->insert(['id' => 1, 'name' => 'Polewali']);
        DB::table('villages')->insert(['id' => 1, 'name' => 'Pekkabata', 'district_id' => 1]);
        DB::table('existing_cooperatives')->insert([
            'id' => 1,
            'nik' => 'PRIVATE-NIK',
            'name' => 'Koperasi Sejahtera',
            'legal_entity_number' => 'AHU-123',
            'form_of_cooperative' => 'Primer',
            'type_of_cooperative' => 'Konsumen',
            'management_model' => 'Konvensional',
            'cooperative_status_id' => 1,
            'business_activity_id' => 1,
            'cooperative_group' => 'Kelompok A',
            'district_id' => 1,
            'village_id' => 1,
            'address' => 'Jalan Merdeka',
            'postal_code' => '91311',
            'number_of_members' => 25,
            'chairperson_name' => 'Siti Aminah',
            'latitude' => -3.4,
            'longitude' => 119.3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('existing_cooperative_images')->insert([
            'existing_cooperative_id' => 1,
            'path' => 'existing-cooperatives/1/images/koperasi.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('existing-cooperatives.profile', 1))
            ->assertOk()
            ->assertSee('Koperasi Sejahtera')
            ->assertSee('Siti Aminah')
            ->assertSee('Perdagangan')
            ->assertSee('Lokasi koperasi di peta')
            ->assertSee('output=embed', false)
            ->assertSee('-3.4%2C119.3', false)
            ->assertSee('Foto-foto koperasi')
            ->assertSee('storage/existing-cooperatives/1/images/koperasi.jpg', false)
            ->assertDontSee('PRIVATE-NIK');
    }
}
