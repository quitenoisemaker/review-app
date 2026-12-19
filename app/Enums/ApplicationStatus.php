<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'New';
    case Shortlisted = 'Shortlisted';
    case Declined = 'Declined';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::cases(),
        );
    }

    /**
     * @return list<self>
     */
    public static function decisionTargets(): array
    {
        return [
            self::Shortlisted,
            self::Declined,
        ];
    }

    public function canTransitionTo(self $target): bool
    {
        return $this === self::New
            && in_array($target, self::decisionTargets(), true);
    }
}
