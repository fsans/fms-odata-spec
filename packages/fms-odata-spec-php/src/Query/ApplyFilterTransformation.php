<?php

declare(strict_types=1);

namespace FmsOData\Spec\Query;

/** $apply filter transformation (FMS 26.1.1+). */
final readonly class ApplyFilterTransformation implements ApplyTransformation
{
    public function __construct(
        /** OData boolean filter expression. May reference input fields or aggregate aliases depending on chain position. */
        public string $filter,
    ) {}

    public function type(): string
    {
        return 'filter';
    }
}
