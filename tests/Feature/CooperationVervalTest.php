<?php

namespace Tests\Feature;

use App\Http\Requests\CooperationStoreRequest;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CooperationVervalTest extends TestCase
{
    public function test_cooperations_table_has_status_verval_column(): void
    {
        Schema::create('cooperations', function (Blueprint $table) {
            $table->id();
            $table->boolean('nib')->default(false);
        });

        try {
            $migration = require database_path(
                'migrations/2026_12_12_000000_add_status_verval_to_cooperations_table.php'
            );
            $migration->up();

            $this->assertTrue(Schema::hasColumn('cooperations', 'status_verval'));
        } finally {
            Schema::dropIfExists('cooperations');
        }
    }

    public function test_status_verval_accepts_yes_or_no_values(): void
    {
        $rule = (new CooperationStoreRequest())->rules()['status_verval'];

        foreach (['1', '0'] as $value) {
            $this->assertFalse(Validator::make(
                ['status_verval' => $value],
                ['status_verval' => $rule]
            )->fails());
        }
    }

    public function test_status_verval_rejects_missing_or_invalid_values(): void
    {
        $rule = (new CooperationStoreRequest())->rules()['status_verval'];

        foreach ([null, 'invalid'] as $value) {
            $this->assertTrue(Validator::make(
                ['status_verval' => $value],
                ['status_verval' => $rule]
            )->fails());
        }
    }

    public function test_savings_and_member_count_are_optional_non_negative_integers(): void
    {
        $rules = (new CooperationStoreRequest())->rules();
        $optionalCountRules = array_intersect_key($rules, array_flip([
            'principal_saving',
            'mandatory_saving',
            'number_of_member',
        ]));

        $this->assertFalse(Validator::make([
            'principal_saving' => null,
            'mandatory_saving' => null,
            'number_of_member' => null,
        ], $optionalCountRules)->fails());

        $this->assertTrue(Validator::make([
            'principal_saving' => -1,
            'mandatory_saving' => 0,
            'number_of_member' => 10,
        ], $optionalCountRules)->fails());
    }
}
