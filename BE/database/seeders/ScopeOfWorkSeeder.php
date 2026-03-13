<?php

namespace Database\Seeders;

use App\Models\ScopeOfWork;
use App\Models\ServiceType;
use Illuminate\Database\Seeder;

class ScopeOfWorkSeeder extends Seeder
{
    public function run(): void
    {
        $serviceTypes = ServiceType::pluck('id', 'code');

        $scopeOfWorks = [
            [
                'code' => 'SOW-MECH-001',
                'name' => 'Mechanical Equipment Inspection',
                'service_type_code' => 'MECH',
                'items' => [
                    'Visual check for mechanical damage',
                    'Verify nameplate and documentation',
                    'Check rotating parts and bearings',
                    'Inspect seals and gaskets',
                ],
            ],
            [
                'code' => 'SOW-ELEC-001',
                'name' => 'Electrical Equipment Inspection',
                'service_type_code' => 'ELEC',
                'items' => [
                    'Insulation resistance test',
                    'Terminal connection check',
                    'Earthing continuity verification',
                    'Nameplate rating verification',
                    'Visual damage assessment',
                ],
            ],
            [
                'code' => 'SOW-STRU-001',
                'name' => 'Structural Integrity Assessment',
                'service_type_code' => 'STRU',
                'items' => [
                    'Visual inspection for cracks and deformation',
                    'Weld seam inspection',
                    'Dimensional check',
                    'Coating condition assessment',
                ],
            ],
            [
                'code' => 'SOW-QC-001',
                'name' => 'Incoming Goods Quality Control',
                'service_type_code' => 'QC',
                'items' => [
                    'Document and certificate verification',
                    'Quantity and item check',
                    'Dimensional and visual inspection',
                    'Material test report review',
                    'Marking and identification check',
                ],
            ],
            [
                'code' => 'SOW-NDT-001',
                'name' => 'NDT Inspection Package',
                'service_type_code' => 'NDT',
                'items' => [
                    'Surface preparation assessment',
                    'NDT technique selection review',
                    'Defect detection and recording',
                    'Report and documentation',
                ],
            ],
            [
                'code' => 'SOW-PRES-001',
                'name' => 'Hydrostatic Pressure Test',
                'service_type_code' => 'PRES',
                'items' => [
                    'Pre-test visual inspection',
                    'Test medium preparation',
                    'Pressurisation and hold',
                    'Leak detection',
                    'Depressurisation and dry-out',
                ],
            ],
            [
                'code' => 'SOW-VIS-001',
                'name' => 'Detailed Visual Inspection',
                'service_type_code' => 'VIS',
                'items' => [
                    'External surface visual check',
                    'Internal visual inspection',
                    'Coating and painting condition',
                    'Identification marking check',
                ],
            ],
            [
                'code' => 'SOW-DIM-001',
                'name' => 'Dimensional Verification',
                'service_type_code' => 'DIM',
                'items' => [
                    'Critical dimension measurement',
                    'Tolerance conformance check',
                    'Thread gauging',
                    'Flange face condition check',
                ],
            ],
            [
                'code' => 'SOW-FUNC-001',
                'name' => 'Functional Test Package',
                'service_type_code' => 'FUNC',
                'items' => [
                    'Pre-functional check',
                    'Operational test',
                    'Safety device verification',
                    'Performance baseline recording',
                    'Post-test documentation',
                ],
            ],
            [
                'code' => 'SOW-COAT-001',
                'name' => 'Coating Inspection',
                'service_type_code' => 'COAT',
                'items' => [
                    'Surface preparation check',
                    'Dry film thickness measurement',
                    'Adhesion test',
                    'Holiday detection',
                ],
            ],
            [
                'code' => 'SOW-WELD-001',
                'name' => 'Weld Visual Inspection',
                'service_type_code' => 'WELD',
                'items' => [
                    'Weld dimension check',
                    'Surface defect assessment',
                    'Root pass inspection',
                    'Post-weld heat treatment verification',
                ],
            ],
            [
                'code' => 'SOW-MATV-001',
                'name' => 'Material Verification',
                'service_type_code' => 'MATV',
                'items' => [
                    'PMI (Positive Material Identification)',
                    'Hardness testing',
                    'Material certificate review',
                    'Heat number traceability',
                    'Chemical composition verification',
                ],
            ],
            [
                'code' => 'SOW-HYDR-001',
                'name' => 'Hydrotest Package',
                'service_type_code' => 'HYDR',
                'items' => [
                    'System isolation and preparation',
                    'Test pressure calculation review',
                    'Gauge calibration check',
                    'Pressurisation sequence',
                    'Leak test and documentation',
                ],
            ],
            [
                'code' => 'SOW-UT-001',
                'name' => 'Ultrasonic Testing Package',
                'service_type_code' => 'UT',
                'items' => [
                    'Equipment calibration',
                    'Scanning procedure execution',
                    'Indication recording',
                    'Final report generation',
                ],
            ],
            [
                'code' => 'SOW-RT-001',
                'name' => 'Radiographic Testing Package',
                'service_type_code' => 'RT',
                'items' => [
                    'Film placement and exposure',
                    'Film processing',
                    'Radiograph interpretation',
                    'Accept/reject per code',
                    'Report submission',
                ],
            ],
            [
                'code' => 'SOW-MPT-001',
                'name' => 'Magnetic Particle Test',
                'service_type_code' => 'MPT',
                'items' => [
                    'Surface cleaning and preparation',
                    'Magnetisation',
                    'Particle application',
                    'Indication evaluation',
                ],
            ],
            [
                'code' => 'SOW-LPT-001',
                'name' => 'Liquid Penetrant Test',
                'service_type_code' => 'LPT',
                'items' => [
                    'Surface preparation',
                    'Penetrant application and dwell',
                    'Excess removal',
                    'Developer application',
                    'Indication evaluation and report',
                ],
            ],
            [
                'code' => 'SOW-FACC-001',
                'name' => 'Final Acceptance Inspection',
                'service_type_code' => 'FACC',
                'items' => [
                    'Document completeness check',
                    'Physical condition final review',
                    'Tagging and marking verification',
                    'Punch list clearance',
                ],
            ],
            [
                'code' => 'SOW-PRESHIP-001',
                'name' => 'Pre-Shipment Inspection',
                'service_type_code' => 'PRESHIP',
                'items' => [
                    'Packing and crating check',
                    'Quantity verification against packing list',
                    'Preservation status check',
                    'Documentation completeness',
                    'Load-out condition recording',
                ],
            ],
            [
                'code' => 'SOW-INCOM-001',
                'name' => 'Incoming Goods Inspection',
                'service_type_code' => 'INCOM',
                'items' => [
                    'Delivery order verification',
                    'Packaging damage inspection',
                    'Quantity count',
                    'Tag number matching',
                ],
            ],
        ];

        foreach ($scopeOfWorks as $sowData) {
            $items = $sowData['items'];
            $serviceTypeCode = $sowData['service_type_code'];

            $sow = ScopeOfWork::create([
                'code' => $sowData['code'],
                'name' => $sowData['name'],
                'service_type_id' => $serviceTypes[$serviceTypeCode] ?? null,
            ]);

            foreach ($items as $index => $itemName) {
                $sow->items()->create([
                    'name' => $itemName,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
