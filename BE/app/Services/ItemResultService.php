<?php

namespace App\Services;

use App\Models\InspectionItem;
use App\Models\InspectionItemResult;
use Illuminate\Support\Facades\DB;

class ItemResultService
{
    public function saveResults(InspectionItem $item, array $results): void
    {
        DB::transaction(function () use ($item, $results) {
            foreach ($results as $resultData) {
                InspectionItemResult::updateOrCreate(
                    [
                        'inspection_item_id' => $item->id,
                        'inspection_parameter_id' => $resultData['inspection_parameter_id'],
                    ],
                    [
                        'result_value' => $resultData['result_value'] ?? null,
                        'result_status' => $resultData['result_status'] ?? 'pending',
                        'notes' => $resultData['notes'] ?? null,
                        'inspected_at' => now(),
                    ]
                );
            }

            $this->updateProgress($item);
        });
    }

    private function updateProgress(InspectionItem $item): void
    {
        $total = $item->results()->count();
        $resolved = $item->results()
            ->whereIn('result_status', ['pass', 'fail', 'na'])
            ->count();

        $percentage = $total > 0 ? round(($resolved / $total) * 100, 2) : 0;

        $item->update(['progress_percentage' => $percentage]);
    }
}
