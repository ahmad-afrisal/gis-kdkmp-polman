<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CooperationProfileTest extends TestCase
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
            $table->string('legal_entity_number')->nullable();
            $table->date('date_legal_entity_number')->nullable();
            $table->text('full_address');
            $table->unsignedBigInteger('village_id');
            $table->unsignedBigInteger('bussiness_assistant_id');
            $table->string('latitude')->nullable();
            $table->string('longtitude')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->integer('principal_saving');
            $table->integer('mandatory_saving');
            $table->string('subdomain');
            $table->boolean('status_verval')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cooperation_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('contact_management', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->string('leader_name')->nullable();
            $table->string('leader_phone_number')->nullable();
            $table->string('name_of_deputy_member')->nullable();
            $table->string('deputy_member_phone_number')->nullable();
            $table->string('name_of_deputy_business')->nullable();
            $table->string('deputy_business_phone_number')->nullable();
            $table->string('name_of_secretary')->nullable();
            $table->string('secretary_phone_number')->nullable();
            $table->string('name_of_treasurer')->nullable();
            $table->string('treasurer_phone_number')->nullable();
            $table->string('head_supervisory_board_name')->nullable();
            $table->string('head_supervisory_board_phone_number')->nullable();
            $table->string('member_supervisory_board_i_name')->nullable();
            $table->string('member_supervisory_board_i_phone_number')->nullable();
            $table->string('member_supervisory_board_ii_name')->nullable();
            $table->string('member_supervisory_board_ii_phone_number')->nullable();
            $table->timestamps();
        });

        Schema::create('form_tens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->integer('initial_membership')->nullable();
            $table->integer('addition_of_members')->nullable();
        });

        Schema::create('cooperation_managers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->boolean('has_manager');
            $table->string('name')->nullable();
            $table->string('contact')->nullable();
            $table->unsignedInteger('employee_count')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cooperation_gerais', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->string('development_status');
            $table->decimal('developer_progress', 5, 2)->nullable();
            $table->decimal('field_progress', 5, 2)->nullable();
            $table->string('gerai_status');
            $table->text('description')->nullable();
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

        Schema::create('cooperation_administrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
            $table->json('items');
            $table->timestamps();
            $table->softDeletes();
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

    public function test_koperasi_merah_putih_profile_shows_related_public_data(): void
    {
        DB::table('districts')->insert(['id' => 1, 'name' => 'Polewali']);
        DB::table('villages')->insert(['id' => 1, 'name' => 'Pekkabata', 'district_id' => 1]);
        DB::table('cooperations')->insert([
            'id' => 1,
            'name' => 'Koperasi Merah Putih Pekkabata',
            'legal_entity_number' => 'AHU-123',
            'date_legal_entity_number' => '2026-01-15',
            'full_address' => 'Jalan Merdeka',
            'village_id' => 1,
            'bussiness_assistant_id' => 1,
            'latitude' => '-3.4',
            'longtitude' => '119.3',
            'phone' => '08123456789',
            'email' => 'koperasi@example.test',
            'principal_saving' => 100000,
            'mandatory_saving' => 10000,
            'subdomain' => 'koperasi.example.test',
            'status_verval' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('cooperation_images')->insert([
            'cooperation_id' => 1,
            'path' => 'cooperations/1/images/gerai.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('contact_management')->insert([
            'cooperation_id' => 1,
            'leader_name' => 'Budi Pengurus',
            'leader_phone_number' => '0811111111',
            'head_supervisory_board_name' => 'Siti Pengawas',
            'head_supervisory_board_phone_number' => '0833333333',
            'member_supervisory_board_i_name' => 'Rina Pengawas',
            'member_supervisory_board_ii_name' => 'Dodi Pengawas',
            'member_supervisory_board_i_phone_number' => '0844444444',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('form_tens')->insert([
            'cooperation_id' => 1,
            'initial_membership' => 25,
            'addition_of_members' => 5,
        ]);
        DB::table('cooperation_managers')->insert([
            'cooperation_id' => 1,
            'has_manager' => true,
            'name' => 'Dewi Manager',
            'contact' => '0822222222',
            'employee_count' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('cooperation_gerais')->insert([
            'cooperation_id' => 1,
            'development_status' => 'proses_pembangunan',
            'developer_progress' => 60,
            'field_progress' => 45,
            'gerai_status' => 'belum_buka',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('cooperation_sarpras')->insert([
            'cooperation_id' => 1,
            'items' => json_encode(['item_1' => true, 'item_2' => false]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('cooperation_administrations')->insert([
            'cooperation_id' => 1,
            'items' => json_encode(['item_1' => true, 'item_2' => false]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('rats')->insert([
            'cooperative_type' => 'merah_putih',
            'cooperative_id' => 1,
            'rat_date' => '2026-02-20',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('cooperations.profile', 1))
            ->assertOk()
            ->assertSee('Menyiapkan informasi koperasi')
            ->assertSee('Koperasi Merah Putih Pekkabata')
            ->assertSee('Dalam proses pembangunan')
            ->assertSee('Siti Pengawas')
            ->assertSee('Anggota Pengawas')
            ->assertSee('Rina Pengawas, Dodi Pengawas')
            ->assertSee('Budi Pengurus')
            ->assertSee('Dewi Manager')
            ->assertSee('20-02-2026')
            ->assertSee('Truk 6 Ban Bak Kayu/Besi')
            ->assertSee('Akta Pendirian')
            ->assertDontSee('Sumber data: kontak')
            ->assertDontSee('Anggota Pengawas I')
            ->assertDontSee('Anggota Pengawas II')
            ->assertDontSee('Progres lapangan')
            ->assertDontSee('0811111111')
            ->assertDontSee('0833333333')
            ->assertDontSee('0844444444')
            ->assertDontSee('0822222222')
            ->assertSee('output=embed', false)
            ->assertSee('cooperations/1/images/gerai.jpg', false);
    }
}
