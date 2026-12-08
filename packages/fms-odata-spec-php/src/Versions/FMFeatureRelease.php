<?php

declare(strict_types=1);

namespace FmsOData\Spec\Versions;

/** A capability or behavior change introduced in an exact server point release. */
final readonly class FMFeatureRelease
{
    public function __construct(
        public FMFeatureReleaseKind $kind,
        public string $minVersion,
        public string $summary,
        public ?string $notes = null,
    ) {}
}
