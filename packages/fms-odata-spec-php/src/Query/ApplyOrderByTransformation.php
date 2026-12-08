<?php

declare(strict_types=1);

namespace FmsOData\Spec\Query;

/** $apply orderby transformation (FMS 26.1.1+). */
final readonly class ApplyOrderByTransformation implements ApplyTransformation
{
    /** @param list<OrderByClause> $orderby */
    public function __construct(
        public array $orderby,
    ) {}

    public function type(): string
    {
        return 'orderby';
    }
}
