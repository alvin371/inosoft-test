<?php

namespace Database\Seeders;

use App\Models\Allocation;
use Illuminate\Database\Seeder;

class AllocationSeeder extends Seeder
{
    public function run(): void
    {
        $allocations = [
            ['code' => 'ALLOC-001', 'name' => 'Project Alpha', 'description' => 'Allocated to Project Alpha'],
            ['code' => 'ALLOC-002', 'name' => 'Project Beta', 'description' => 'Allocated to Project Beta'],
            ['code' => 'ALLOC-003', 'name' => 'Project Gamma', 'description' => 'Allocated to Project Gamma'],
            ['code' => 'ALLOC-004', 'name' => 'Project Delta', 'description' => 'Allocated to Project Delta'],
            ['code' => 'ALLOC-005', 'name' => 'General Stock', 'description' => 'General warehouse stock'],
            ['code' => 'ALLOC-006', 'name' => 'Maintenance Reserve', 'description' => 'Reserved for maintenance use'],
            ['code' => 'ALLOC-007', 'name' => 'Capex 2025', 'description' => 'Capital expenditure 2025 budget'],
            ['code' => 'ALLOC-008', 'name' => 'Opex 2025', 'description' => 'Operational expenditure 2025 budget'],
            ['code' => 'ALLOC-009', 'name' => 'Emergency Spares', 'description' => 'Emergency spare parts inventory'],
            ['code' => 'ALLOC-010', 'name' => 'Insurance Spare', 'description' => 'Insurance required spare parts'],
            ['code' => 'ALLOC-011', 'name' => 'Customer A Demand', 'description' => 'Allocated for Customer A demand'],
            ['code' => 'ALLOC-012', 'name' => 'Customer B Demand', 'description' => 'Allocated for Customer B demand'],
            ['code' => 'ALLOC-013', 'name' => 'Rental Pool', 'description' => 'Available for rental'],
            ['code' => 'ALLOC-014', 'name' => 'Decommission', 'description' => 'Pending decommission'],
            ['code' => 'ALLOC-015', 'name' => 'Repair Pool', 'description' => 'In repair queue'],
            ['code' => 'ALLOC-016', 'name' => 'Quarantine Hold', 'description' => 'Under quarantine investigation'],
            ['code' => 'ALLOC-017', 'name' => 'Export Pending', 'description' => 'Awaiting export clearance'],
            ['code' => 'ALLOC-018', 'name' => 'Import Pending', 'description' => 'Awaiting import clearance'],
            ['code' => 'ALLOC-019', 'name' => 'Long-Term Storage', 'description' => 'Long-term storage allocation'],
            ['code' => 'ALLOC-020', 'name' => 'Write-off Pending', 'description' => 'Pending write-off approval'],
        ];

        foreach ($allocations as $data) {
            Allocation::create($data);
        }
    }
}
