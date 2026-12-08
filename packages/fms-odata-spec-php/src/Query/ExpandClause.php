<?php

declare(strict_types=1);

namespace FmsOData\Spec\Query;

/** Typed representation of an $expand navigation clause. */
final readonly class ExpandClause
{
    public function __construct(
        public string $navigationProperty,
        public ?ExpandOptions $options = null,
    ) {}
}
