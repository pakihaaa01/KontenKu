<?php

use App\Services\TriangleClassifier;

it('returns Tidak Segitiga for non-positive sides', function () {
    expect(TriangleClassifier::classify(0, 1, 1))->toBe('Tidak Segitiga');
    expect(TriangleClassifier::classify(-1, 2, 2))->toBe('Tidak Segitiga');
});

it('returns Tidak Segitiga for degenerate triangles (largest >= sum of others)', function () {
    expect(TriangleClassifier::classify(1, 2, 3))->toBe('Tidak Segitiga');
    expect(TriangleClassifier::classify(1, 1, 2))->toBe('Tidak Segitiga');
});

it('classifies equilateral triangles (integers)', function () {
    expect(TriangleClassifier::classify(3, 3, 3))->toBe('Sama Sisi');
});

it('classifies equilateral triangles (floats, within tolerance)', function () {
    // 2.99, 3.01, 3.00 should be considered Sama Sisi per spec
    expect(TriangleClassifier::classify(2.99, 3.01, 3.00))->toBe('Sama Sisi');
});

it('classifies isosceles triangles', function () {
    expect(TriangleClassifier::classify(5, 5, 3))->toBe('Sama Kaki');
    // close floats
    expect(TriangleClassifier::classify(5.00, 5.01, 3.00))->toBe('Sama Kaki');
});

it('classifies right triangles (integers and floats)', function () {
    expect(TriangleClassifier::classify(3, 4, 5))->toBe('Siku-Siku');
    expect(TriangleClassifier::classify(1.5, 2.0, 2.5))->toBe('Siku-Siku');
});

it('classifies right isosceles (1,1,sqrt(2)) as Siku-Siku', function () {
    $hyp = sqrt(2);
    expect(TriangleClassifier::classify(1.0, 1.0, $hyp))->toBe('Siku-Siku');
});

it('classifies scalene triangles as Segitiga Bebas', function () {
    expect(TriangleClassifier::classify(4, 5, 6))->toBe('Segitiga Bebas');
});

it('works with unordered inputs', function () {
    expect(TriangleClassifier::classify(5, 3, 5))->toBe('Sama Kaki');
});

it('boundary checks: near-degenerate cases', function () {
    // slightly less than degenerate -> isosceles (two sides equal) => Sama Kaki
    expect(TriangleClassifier::classify(2.0, 2.0, 3.999))->toBe('Sama Kaki');
    // exactly degenerate
    expect(TriangleClassifier::classify(2.0, 2.0, 4.0))->toBe('Tidak Segitiga');
});

// --- Explicit basis-path tests (one test per independent path from the basis set) ---

it('basis path 1: non-positive sides -> Tidak Segitiga', function () {
    expect(TriangleClassifier::classify(0.0, 5.0, 5.0))->toBe('Tidak Segitiga');
});

it('basis path 2: degenerate (largest >= sum others) -> Tidak Segitiga', function () {
    expect(TriangleClassifier::classify(1.0, 2.0, 3.0))->toBe('Tidak Segitiga');
});

it('basis path 3: equilateral integer -> Sama Sisi', function () {
    expect(TriangleClassifier::classify(7.0, 7.0, 7.0))->toBe('Sama Sisi');
});

it('basis path 4: pythagorean integer -> Siku-Siku', function () {
    expect(TriangleClassifier::classify(6.0, 8.0, 10.0))->toBe('Siku-Siku');
});

it('basis path 5: isosceles (pair equal) non-right -> Sama Kaki', function () {
    expect(TriangleClassifier::classify(9.0, 9.0, 5.0))->toBe('Sama Kaki');
});

it('basis path 6: scalene valid -> Segitiga Bebas', function () {
    expect(TriangleClassifier::classify(8.0, 11.0, 13.0))->toBe('Segitiga Bebas');
});

it('basis path 7: equilateral float within EPS -> Sama Sisi', function () {
    expect(TriangleClassifier::classify(4.01, 4.0, 3.99))->toBe('Sama Sisi');
});

it('basis path 8: pythagorean float -> Siku-Siku', function () {
    expect(TriangleClassifier::classify(2.25, 3.0, 3.75))->toBe('Siku-Siku');
});

it('basis path 9: right isosceles -> Siku-Siku (priority pythagoras)', function () {
    $h = sqrt(2.0);
    expect(TriangleClassifier::classify(1.0, 1.0, $h))->toBe('Siku-Siku');
});

it('basis path 10: unordered inputs produce isosceles correctly', function () {
    expect(TriangleClassifier::classify(5.0, 3.0, 5.0))->toBe('Sama Kaki');
});

it('basis path 11: boundary just below degenerate -> Sama Kaki', function () {
    expect(TriangleClassifier::classify(2.0, 2.0, 3.9999))->toBe('Sama Kaki');
});

it('basis path 12: exact degenerate boundary -> Tidak Segitiga', function () {
    expect(TriangleClassifier::classify(10.0, 4.0, 6.0))->toBe('Tidak Segitiga');
});
