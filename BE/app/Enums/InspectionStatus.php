<?php

namespace App\Enums;

enum InspectionStatus: string
{
    case Open = 'open';
    case ForReview = 'for_review';
    case Completed = 'completed';

    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Open => [self::ForReview],
            self::ForReview => [self::Completed, self::Open],
            self::Completed => [],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedTransitions(), true);
    }

    public function isEditable(): bool
    {
        return $this === self::Open;
    }

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::ForReview => 'For Review',
            self::Completed => 'Completed',
        };
    }
}
