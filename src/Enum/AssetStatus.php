<?php

declare(strict_types=1);

namespace App\Enum;

enum AssetStatus: string
{
    case IN_SERVICE = 'in_service';
    case MAINTENANCE = 'maintenance';
    case RETIRED = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::IN_SERVICE => 'En service',
            self::MAINTENANCE => 'En maintenance',
            self::RETIRED => 'Réformé',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::IN_SERVICE => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
            self::MAINTENANCE => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
            self::RETIRED => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
        };
    }
}