<?php

namespace App\Services;

use App\Enums\InspectionStatus;
use App\Enums\ReviewAction;
use App\Models\Inspection;
use Illuminate\Support\Facades\DB;

final class InspectionWorkflowService
{
    public function submit(Inspection $inspection, ?string $comment = null): Inspection
    {
        $this->guardTransition($inspection, InspectionStatus::ForReview);

        if ($inspection->items()->count() === 0) {
            throw new \DomainException('Inspection must have at least one item before submitting.');
        }

        return $this->transition(
            $inspection,
            InspectionStatus::ForReview,
            ReviewAction::Submitted,
            $comment,
            ['submitted_at' => now(), 'date_submitted' => now()]
        );
    }

    public function approve(Inspection $inspection, ?string $comment = null): Inspection
    {
        if ($inspection->status !== InspectionStatus::ForReview) {
            throw new \DomainException(
                "Inspection must be in 'for_review' status to approve."
            );
        }

        return DB::transaction(function () use ($inspection, $comment) {
            $inspection->update(['reviewed_at' => now()]);

            $inspection->reviews()->create([
                'action' => ReviewAction::Approved->value,
                'comment' => $comment,
                'acted_at' => now(),
            ]);

            return $inspection->fresh();
        });
    }

    public function returnToOpen(Inspection $inspection, ?string $comment = null): Inspection
    {
        $this->guardTransition($inspection, InspectionStatus::Open);

        return $this->transition(
            $inspection,
            InspectionStatus::Open,
            ReviewAction::Returned,
            $comment,
        );
    }

    public function complete(Inspection $inspection, ?string $comment = null): Inspection
    {
        $this->guardTransition($inspection, InspectionStatus::Completed);

        return $this->transition(
            $inspection,
            InspectionStatus::Completed,
            ReviewAction::Approved,
            $comment,
            ['completed_at' => now()]
        );
    }

    private function guardTransition(Inspection $inspection, InspectionStatus $target): void
    {
        if (! $inspection->status->canTransitionTo($target)) {
            throw new \DomainException(
                "Cannot transition inspection from '{$inspection->status->value}' to '{$target->value}'."
            );
        }
    }

    private function transition(
        Inspection $inspection,
        InspectionStatus $toStatus,
        ReviewAction $action,
        ?string $comment,
        array $extra = []
    ): Inspection {
        return DB::transaction(function () use ($inspection, $toStatus, $action, $comment, $extra) {
            $fromStatus = $inspection->status->value;

            $inspection->update(array_merge(['status' => $toStatus->value], $extra));

            $inspection->reviews()->create([
                'action' => $action->value,
                'comment' => $comment,
                'acted_at' => now(),
            ]);

            $inspection->statusHistories()->create([
                'from_status' => $fromStatus,
                'to_status' => $toStatus->value,
                'changed_at' => now(),
            ]);

            return $inspection->fresh();
        });
    }
}
