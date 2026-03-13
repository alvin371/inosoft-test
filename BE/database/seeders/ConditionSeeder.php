<?php

namespace Database\Seeders;

use App\Models\Condition;
use Illuminate\Database\Seeder;

class ConditionSeeder extends Seeder
{
    public function run(): void
    {
        $conditions = [
            ['code' => 'NEW', 'name' => 'New', 'description' => 'Brand new, unused condition'],
            ['code' => 'GU', 'name' => 'Good Used', 'description' => 'Used but in good working condition'],
            ['code' => 'FU', 'name' => 'Fair Used', 'description' => 'Used with minor wear and tear'],
            ['code' => 'PU', 'name' => 'Poor Used', 'description' => 'Used with significant wear and tear'],
            ['code' => 'SVC', 'name' => 'Serviceable', 'description' => 'Fit for service with minor repairs'],
            ['code' => 'REP', 'name' => 'Repairable', 'description' => 'Requires repair before use'],
            ['code' => 'BR', 'name' => 'Beyond Repair', 'description' => 'Cannot be repaired economically'],
            ['code' => 'SCRAP', 'name' => 'Scrap', 'description' => 'Only scrap value remaining'],
            ['code' => 'REFURB', 'name' => 'Refurbished', 'description' => 'Restored to working condition'],
            ['code' => 'RECERT', 'name' => 'Recertified', 'description' => 'Recertified for continued use'],
            ['code' => 'DMG', 'name' => 'Damaged', 'description' => 'Physically damaged'],
            ['code' => 'CORR', 'name' => 'Corroded', 'description' => 'Shows signs of corrosion'],
            ['code' => 'MOD', 'name' => 'Modified', 'description' => 'Has been modified from original'],
            ['code' => 'UNK', 'name' => 'Unknown', 'description' => 'Condition cannot be determined'],
            ['code' => 'CN', 'name' => 'Certified New', 'description' => 'New with certification documentation'],
            ['code' => 'SN', 'name' => 'Surplus New', 'description' => 'Surplus stock, never used'],
            ['code' => 'SUS', 'name' => 'Surplus Used', 'description' => 'Surplus stock, previously used'],
            ['code' => 'REJ', 'name' => 'Rejected', 'description' => 'Failed inspection or quality check'],
            ['code' => 'HOLD', 'name' => 'On Hold', 'description' => 'Placed on hold pending decision'],
            ['code' => 'QUAR', 'name' => 'Quarantine', 'description' => 'Quarantined pending investigation'],
        ];

        foreach ($conditions as $data) {
            Condition::create($data);
        }
    }
}
