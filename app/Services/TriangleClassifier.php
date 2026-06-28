<?php

namespace App\Services;

class TriangleClassifier
{
    // Tolerance for comparing floats (e.g., 2.99 vs 3.00)
    public const EPS = 0.02;

    /**
     * Classify triangle type from three side lengths.
     * Returns one of:
     *  - "Tidak Segitiga"
     *  - "Sama Sisi"
     *  - "Sama Kaki"
     *  - "Siku-Siku"
     *  - "Segitiga Bebas"
     */
    public static function classify(float $a, float $b, float $c): string
    {
        // Any non-positive side -> not a triangle
        if ($a <= 0 || $b <= 0 || $c <= 0) {
            return 'Tidak Segitiga';
        }

        // Sort sides so we can reason about the largest
        $sides = [$a, $b, $c];
        sort($sides);
        [$x, $y, $z] = $sides; // x <= y <= z

        // If the largest is >= sum of other two -> not a triangle.
        // Use a *very small* epsilon for the triangle inequality only to avoid
        // classifying very-close-but-less-than sums as degenerate.
        if ($z >= ($x + $y) - 1e-9) {
            return 'Tidak Segitiga';
        }

        // Pairwise equality checks with tolerance
        $eqAB = abs($a - $b) <= self::EPS;
        $eqBC = abs($b - $c) <= self::EPS;
        $eqAC = abs($a - $c) <= self::EPS;

        // All equal -> equilateral
        if ($eqAB && $eqBC && $eqAC) {
            return 'Sama Sisi';
        }

        // Right triangle check (Pythagoras) using tolerance
        $lhs = $z * $z;
        $rhs = $x * $x + $y * $y;
        if (abs($lhs - $rhs) <= self::EPS) {
            return 'Siku-Siku';
        }

        // Isosceles (any pair equal but not all equal)
        if ($eqAB || $eqBC || $eqAC) {
            return 'Sama Kaki';
        }

        // Otherwise it's a general triangle
        return 'Segitiga Bebas';
    }
}
