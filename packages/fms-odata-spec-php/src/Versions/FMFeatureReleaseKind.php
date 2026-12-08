<?php

declare(strict_types=1);

namespace FmsOData\Spec\Versions;

/** Exact-release entry kind. */
enum FMFeatureReleaseKind: string
{
    case CAPABILITY = 'capability';
    case BEHAVIOR_FIX = 'behavior-fix';
    case PERFORMANCE_FIX = 'performance-fix';
}
