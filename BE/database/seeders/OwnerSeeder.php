<?php

namespace Database\Seeders;

use App\Models\Owner;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $owners = [
            ['code' => 'OWN-001', 'name' => 'Company Owned'],
            ['code' => 'OWN-002', 'name' => 'Client Owned'],
            ['code' => 'OWN-003', 'name' => 'Third Party Owned'],
            ['code' => 'OWN-004', 'name' => 'Joint Venture Owned'],
            ['code' => 'OWN-005', 'name' => 'Government Owned'],
            ['code' => 'OWN-006', 'name' => 'Leased'],
            ['code' => 'OWN-007', 'name' => 'Rented'],
            ['code' => 'OWN-008', 'name' => 'Consignment'],
            ['code' => 'OWN-009', 'name' => 'Subcontractor Owned'],
            ['code' => 'OWN-010', 'name' => 'Contractor A'],
            ['code' => 'OWN-011', 'name' => 'Contractor B'],
            ['code' => 'OWN-012', 'name' => 'Contractor C'],
            ['code' => 'OWN-013', 'name' => 'Vendor Supplied'],
            ['code' => 'OWN-014', 'name' => 'Fabricator Owned'],
            ['code' => 'OWN-015', 'name' => 'Insurance Claim'],
            ['code' => 'OWN-016', 'name' => 'Salvage'],
            ['code' => 'OWN-017', 'name' => 'Abandoned'],
            ['code' => 'OWN-018', 'name' => 'Unknown Ownership'],
            ['code' => 'OWN-019', 'name' => 'Shared Ownership'],
            ['code' => 'OWN-020', 'name' => 'Trust Owned'],
        ];

        foreach ($owners as $data) {
            Owner::create($data);
        }
    }
}
