<?php

declare(strict_types=1);

namespace App\Enums;

use App\Concerns\EnumUtils;
use Carbon\CarbonImmutable;

enum RateLimitPeriod: string
{
    use EnumUtils;

    case Minute = 'minute';
    case Hour = 'hour';
    case Day = 'day';

    public function label(): string
    {
        return match ($this) {
            self::Minute => 'Per minute',
            self::Hour => 'Per hour',
            self::Day => 'Per day',
        };
    }

    /**
     * Start of the rolling window ending now, on the app clock that
     * `created_at` is stored in (a bound UTC time would be read as app
     * time and move the window by the offset). Provider rate
     * limits are rolling (the last 60s/3600s/86400s), unlike
     * FreeUsagePeriod's calendar resets.
     */
    public function windowStart(): CarbonImmutable
    {
        $now = CarbonImmutable::now();

        return match ($this) {
            self::Minute => $now->subMinute(),
            self::Hour => $now->subHour(),
            self::Day => $now->subDay(),
        };
    }

    /**
     * Value/label option pairs for select components.
     *
     * @return list<array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $period): array => ['value' => $period->value, 'label' => $period->label()],
            self::cases(),
        );
    }
}
