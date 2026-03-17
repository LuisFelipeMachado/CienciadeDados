<?php

namespace App\Services;

class StatisticsService
{
    public function mean(array $values): float
    {
        return count($values) > 0 ? array_sum($values) / count($values) : 0;
    }

    public function median(array $values): float
    {
        sort($values);
        $count = count($values);
        if ($count === 0) return 0;

        $middle = intdiv($count, 2);
        if ($count % 2 === 0) {
            return ($values[$middle - 1] + $values[$middle]) / 2;
        }
        return $values[$middle];
    }

    public function mode(array $values): mixed
    {
        $counts = array_count_values(array_map('strval', $values));
        arsort($counts);
        return array_key_first($counts);
    }

    public function standardDeviation(array $values): float
    {
        $count = count($values);
        if ($count < 2) return 0;

        $mean = $this->mean($values);
        $sumSquares = array_sum(array_map(fn($v) => pow($v - $mean, 2), $values));
        return sqrt($sumSquares / ($count - 1));
    }

    public function variance(array $values): float
    {
        return pow($this->standardDeviation($values), 2);
    }

    public function min(array $values): mixed
    {
        return count($values) > 0 ? min($values) : 0;
    }

    public function max(array $values): mixed
    {
        return count($values) > 0 ? max($values) : 0;
    }

    public function quartiles(array $values): array
    {
        sort($values);
        $count = count($values);

        return [
            'Q1' => $this->percentile($values, 25),
            'Q2' => $this->median($values),
            'Q3' => $this->percentile($values, 75),
        ];
    }

    public function percentile(array $values, float $percentile): float
    {
        sort($values);
        $index = ($percentile / 100) * (count($values) - 1);
        $lower = floor($index);
        $upper = ceil($index);
        $fraction = $index - $lower;

        if ($lower == $upper) {
            return $values[(int)$lower];
        }

        return $values[(int)$lower] * (1 - $fraction) + $values[(int)$upper] * $fraction;
    }

    public function iqr(array $values): float
    {
        $quartiles = $this->quartiles($values);
        return $quartiles['Q3'] - $quartiles['Q1'];
    }

    public function detectOutliers(array $values): array
    {
        $quartiles = $this->quartiles($values);
        $iqr = $quartiles['Q3'] - $quartiles['Q1'];
        $lowerBound = $quartiles['Q1'] - 1.5 * $iqr;
        $upperBound = $quartiles['Q3'] + 1.5 * $iqr;

        $outliers = [];
        foreach ($values as $index => $value) {
            if ($value < $lowerBound || $value > $upperBound) {
                $outliers[] = ['index' => $index, 'value' => $value];
            }
        }

        return [
            'lower_bound' => round($lowerBound, 2),
            'upper_bound' => round($upperBound, 2),
            'outliers' => $outliers,
            'count' => count($outliers),
        ];
    }

    public function countByClass(array $values): array
    {
        $counts = array_count_values(array_map('strval', $values));
        arsort($counts);
        return $counts;
    }

    public function fullAnalysis(array $values): array
    {
        return [
            'count' => count($values),
            'mean' => round($this->mean($values), 2),
            'median' => round($this->median($values), 2),
            'mode' => $this->mode($values),
            'std_dev' => round($this->standardDeviation($values), 2),
            'variance' => round($this->variance($values), 2),
            'min' => $this->min($values),
            'max' => $this->max($values),
            'quartiles' => array_map(fn($v) => round($v, 2), $this->quartiles($values)),
            'iqr' => round($this->iqr($values), 2),
            'outliers' => $this->detectOutliers($values),
        ];
    }

    public function frequencyDistribution(array $values, int $bins = 10): array
    {
        $min = min($values);
        $max = max($values);
        $range = $max - $min;
        $binWidth = $range / $bins;

        $distribution = [];
        for ($i = 0; $i < $bins; $i++) {
            $lower = $min + ($i * $binWidth);
            $upper = $lower + $binWidth;
            $label = round($lower, 1) . '-' . round($upper, 1);
            $count = count(array_filter($values, function ($v) use ($lower, $upper, $i, $bins) {
                return $i === $bins - 1 ? ($v >= $lower && $v <= $upper) : ($v >= $lower && $v < $upper);
            }));
            $distribution[] = ['label' => $label, 'count' => $count];
        }

        return $distribution;
    }
}
