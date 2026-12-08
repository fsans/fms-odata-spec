<?php

declare(strict_types=1);

namespace FmsOData\Spec\Query;

/**
 * $apply record-count aggregate expression (FMS 26.1.1+).
 *
 * This is intentionally separate from AggregateExpression: $count does not
 * aggregate a field, and "<field> with count" is not valid FileMaker syntax.
 */
final readonly class CountAggregateExpression
{
    public function __construct(
        public string $alias,
        /** Always "$count". */
        public string $function = '$count',
    ) {}
}
