<?php

namespace App\Services;

use App\Models\Incident;

/**
 * Rule-based incident priority. Same idea and thresholds as the desktop app
 * (src/Aether.Core/Services/PriorityService.cs): a fixed scoring rule, not AI.
 * Downtime 0-3 points, recorded loss 0-3 points, maximum 6.
 */
class PriorityService
{
    public const DOWNTIME_HIGH = 24;   // hours
    public const DOWNTIME_MEDIUM = 8;  // hours
    public const LOSS_HIGH = 1000;     // k USD
    public const LOSS_MEDIUM = 250;    // k USD

    public static function evaluate(Incident $incident): array
    {
        $factors = [
            self::score('Recorded downtime', $incident->downtime_hours, self::DOWNTIME_HIGH, self::DOWNTIME_MEDIUM, 'h'),
            self::score('Recorded actual loss', $incident->actual_loss_kusd, self::LOSS_HIGH, self::LOSS_MEDIUM, 'k USD'),
        ];

        $scored = array_filter($factors, fn ($f) => $f['points'] !== null);
        if (count($scored) === 0) {
            return ['category' => 'Not rated', 'points' => 0, 'max' => 6, 'factors' => $factors];
        }

        $points = array_sum(array_column($scored, 'points'));

        return ['category' => self::category($points), 'points' => $points, 'max' => 6, 'factors' => $factors];
    }

    public static function category(int $points): string
    {
        return match (true) {
            $points >= 6 => 'Critical',
            $points >= 4 => 'High',
            $points >= 2 => 'Medium',
            default => 'Low',
        };
    }

    private static function score(string $name, ?float $value, float $high, float $medium, string $unit): array
    {
        if ($value === null) {
            return ['name' => $name, 'points' => null, 'note' => 'Not recorded, not counted as zero.'];
        }
        [$pts, $band] = match (true) {
            $value >= $high => [3, "{$high} {$unit} or more"],
            $value >= $medium => [2, "{$medium} to under {$high} {$unit}"],
            $value > 0 => [1, "more than 0 and under {$medium} {$unit}"],
            default => [0, '0 recorded'],
        };

        return ['name' => $name, 'points' => $pts, 'note' => "{$value} {$unit} recorded ({$band})."];
    }
}
