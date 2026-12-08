<?php

declare(strict_types=1);

namespace FmsOData\Spec\Versions;

/** Exact version parts used for point-release feature gates. */
final readonly class FMVersionParts
{
    public function __construct(
        public int $major,
        public int $minor,
        public int $patch,
    ) {}

    /** Parse an exact major.minor.patch version string, or return null. */
    public static function parse(string $raw): ?self
    {
        $parts = \explode('.', \trim($raw));
        if (\count($parts) !== 3) {
            return null;
        }
        foreach ($parts as $part) {
            if ($part === '' || !\ctype_digit($part)) {
                return null;
            }
        }

        return new self((int) $parts[0], (int) $parts[1], (int) $parts[2]);
    }

    /** Compare exact version parts, returning negative, zero, or positive. */
    public function compareTo(self $other): int
    {
        return ($this->major <=> $other->major)
            ?: (($this->minor <=> $other->minor)
                ?: ($this->patch <=> $other->patch));
    }
}
