<?php

namespace Tests\Feature;

use App\Http\Requests\ContactManagementStoreRequest;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ContactManagementStoreRequestTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('cooperations', function (Blueprint $table) {
            $table->id();
        });

        Schema::create('contact_management', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cooperation_id');
        });

        DB::table('cooperations')->insert(['id' => 1]);
        DB::table('contact_management')->insert(['cooperation_id' => 1]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('contact_management');
        Schema::dropIfExists('cooperations');

        parent::tearDown();
    }

    public function test_cooperation_with_existing_contact_management_is_rejected(): void
    {
        $validator = Validator::make(
            ['cooperation_id' => 1],
            (new ContactManagementStoreRequest())->rules(),
            (new ContactManagementStoreRequest())->messages()
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'Data kontak untuk koperasi ini sudah ada.',
            $validator->errors()->first('cooperation_id')
        );
    }

    public function test_cooperation_without_contact_management_is_accepted(): void
    {
        DB::table('cooperations')->insert(['id' => 2]);

        $validator = Validator::make(
            ['cooperation_id' => 2],
            (new ContactManagementStoreRequest())->rules()
        );

        $this->assertFalse($validator->fails());
    }
}
