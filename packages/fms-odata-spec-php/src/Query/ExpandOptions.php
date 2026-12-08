<?php

declare(strict_types=1);

namespace FmsOData\Spec\Query;

/**
 * Options valid inside a typed expand clause.
 *
 * Nested expand and expand counts require FMS 26.1.1+.
 */
final readonly class ExpandOptions
{
    /**
     * @param list<string>|null $select
     * @param list<OrderByClause>|null $orderby
     * @param list<ExpandClause>|null $expand
     */
    public function __construct(
        public ?array $select = null,
        public ?string $filter = null,
        public ?array $orderby = null,
        public ?bool $count = null,
        public ?string $apply = null,
        public ?array $expand = null,
    ) {}
}
