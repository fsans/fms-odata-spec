<?php

declare(strict_types=1);

namespace FmsOData\Spec\Query;

/**
 * $apply transformation.
 *
 * Discriminated by the type() method. Aggregate/groupby are available from
 * FMS 22+; filter/orderby/top chain transformations require FMS 26.1.1+.
 */
interface ApplyTransformation
{
    /** Documented maximum number of chained transformations in one $apply value. */
    public const DOCUMENTED_MAX_TRANSFORMATIONS = 3;

    /** Returns "aggregate", "groupby", "filter", "orderby", or "top". */
    public function type(): string;
}
