<?php

namespace Database\Seeders;

use App\Models\InspectionParameter;
use Illuminate\Database\Seeder;

class InspectionParameterSeeder extends Seeder
{
    public function run(): void
    {
        $parameters = [
            // Boolean (5)
            [
                'code' => 'PARAM-001',
                'name' => 'Leak Test Pass',
                'value_type' => 'boolean',
                'options_json' => null,
                'is_required' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'PARAM-002',
                'name' => 'Corrosion Present',
                'value_type' => 'boolean',
                'options_json' => null,
                'is_required' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'PARAM-003',
                'name' => 'Seal Intact',
                'value_type' => 'boolean',
                'options_json' => null,
                'is_required' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'PARAM-004',
                'name' => 'Label Present',
                'value_type' => 'boolean',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 4,
            ],
            [
                'code' => 'PARAM-005',
                'name' => 'Safety Device Functional',
                'value_type' => 'boolean',
                'options_json' => null,
                'is_required' => true,
                'sort_order' => 5,
            ],
            // Number (5)
            [
                'code' => 'PARAM-006',
                'name' => 'Wall Thickness',
                'description' => 'Measured in mm',
                'value_type' => 'number',
                'options_json' => null,
                'is_required' => true,
                'sort_order' => 6,
            ],
            [
                'code' => 'PARAM-007',
                'name' => 'Pressure Rating',
                'description' => 'Measured in bar',
                'value_type' => 'number',
                'options_json' => null,
                'is_required' => true,
                'sort_order' => 7,
            ],
            [
                'code' => 'PARAM-008',
                'name' => 'Length',
                'description' => 'Measured in mm',
                'value_type' => 'number',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 8,
            ],
            [
                'code' => 'PARAM-009',
                'name' => 'Weight',
                'description' => 'Measured in kg',
                'value_type' => 'number',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 9,
            ],
            [
                'code' => 'PARAM-010',
                'name' => 'Diameter',
                'description' => 'Measured in mm',
                'value_type' => 'number',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 10,
            ],
            // Text (4)
            [
                'code' => 'PARAM-011',
                'name' => 'Manufacturer',
                'value_type' => 'text',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 11,
            ],
            [
                'code' => 'PARAM-012',
                'name' => 'Serial Number',
                'value_type' => 'text',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 12,
            ],
            [
                'code' => 'PARAM-013',
                'name' => 'Batch Number',
                'value_type' => 'text',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 13,
            ],
            [
                'code' => 'PARAM-014',
                'name' => 'Certification Number',
                'value_type' => 'text',
                'options_json' => null,
                'is_required' => false,
                'sort_order' => 14,
            ],
            // Select (6)
            [
                'code' => 'PARAM-015',
                'name' => 'Surface Condition',
                'value_type' => 'select',
                'options_json' => ['Good', 'Fair', 'Poor'],
                'is_required' => true,
                'sort_order' => 15,
            ],
            [
                'code' => 'PARAM-016',
                'name' => 'Thread Condition',
                'value_type' => 'select',
                'options_json' => ['Good', 'Worn', 'Damaged'],
                'is_required' => true,
                'sort_order' => 16,
            ],
            [
                'code' => 'PARAM-017',
                'name' => 'Paint Condition',
                'value_type' => 'select',
                'options_json' => ['New', 'Good', 'Faded', 'Peeled'],
                'is_required' => false,
                'sort_order' => 17,
            ],
            [
                'code' => 'PARAM-018',
                'name' => 'Valve Type',
                'value_type' => 'select',
                'options_json' => ['Gate', 'Globe', 'Ball', 'Butterfly', 'Check', 'Safety Relief'],
                'is_required' => false,
                'sort_order' => 18,
            ],
            [
                'code' => 'PARAM-019',
                'name' => 'Material Grade',
                'value_type' => 'select',
                'options_json' => ['A105', 'A216 WCB', 'A351 CF8M', 'F316', 'Duplex 2205', 'Inconel 625'],
                'is_required' => false,
                'sort_order' => 19,
            ],
            [
                'code' => 'PARAM-020',
                'name' => 'Inspection Class',
                'value_type' => 'select',
                'options_json' => ['Class I', 'Class II', 'Class III', 'Class IV'],
                'is_required' => true,
                'sort_order' => 20,
            ],
        ];

        foreach ($parameters as $data) {
            InspectionParameter::create($data);
        }
    }
}
