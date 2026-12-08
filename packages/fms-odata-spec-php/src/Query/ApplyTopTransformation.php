<?php

declare(strict_types=1);

namespace FmsOData\Spec\Query;

/** $apply top transformation (FMS 26.1.1+). */
final readonly class ApplyTopTransformation implements ApplyTransformation
{
    public function __construct(
        public int $count,
    ) {}

    public function type(): string
    {
        return 'top';
    }
}
