<?php

declare(strict_types=1);

namespace FmsOData\Spec\Versions;

/**
 * Version matrix, names, constants, and feature/query-option helpers.
 *
 * This is a final static facade — no instances are created. Because PHP
 * constants cannot hold DTO instances, the matrix is exposed through the
 * deterministic static method {@see Versions::matrix()}.
 */
final class Versions
{
    /** OData protocol version implemented by FileMaker (latest). */
    public const ODATA_PROTOCOL_VERSION = '4.01';

    /** OData conformance level. */
    public const ODATA_CONFORMANCE_LEVEL = 'intermediate';

    /** Default server-driven page size (records per page). */
    public const DEFAULT_PAGE_SIZE = 10000;

    /** Ordered list of concrete (non-future) versions, oldest first. */
    private const VERSION_ORDER = ['20', '21', '22', '26'];

    /**
     * Human-readable version names keyed by major version string.
     *
     * @return array<string, string>
     */
    /**
     * @return array<int|string, string>
     */
    public static function names(): array
    {
        return [
            '20' => 'Claris FileMaker 2023',
            '21' => 'Claris FileMaker 2024',
            '22' => 'Claris FileMaker 2025',
            '26' => 'Claris FileMaker 2026',
            'future' => 'Future / next',
        ];
    }

    /**
     * The full version feature/query-option matrix keyed by major version string.
     *
     * @return array<int|string, FMVersionInfo>
     */
    public static function matrix(): array
    {
        return [
            '20' => new FMVersionInfo(
                major: FMVersionMajor::V20,
                name: 'Claris FileMaker 2023',
                releaseYear: 2023,
                internalVersion: '20.x',
                status: FMVersionStatus::SUPPORTED,
                odataProtocolVersion: ODataProtocolVersion::V4_0,
                features: new FMFeatureFlags(
                    serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
                    recordCrud: true, recordReferences: true, crossJoin: true, batch: true,
                    scripts: true, scriptsByFmsid: false, scriptListing: false,
                    containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
                    schemaModification: true, webhooks: false, webhookQueryHeaders: false,
                    applyAggregation: false, typeCasting: false, parameterizedFilters: false,
                    simplifiedQuerySyntax: false, nestedQueries: false, batchPreferenceInheritance: false,
                    metadataFiltering: false, immutableIdUrls: false,
                    fmComment: false, aiAnnotation: false, computedAnnotation: false,
                    serverVersionAnnotation: false, enrichedFmComment: false,
                    authBasic: true, authOAuth: false,
                ),
                queryOptions: new FMQueryOptionFlags(
                    filter: true, select: true, orderby: true, top: true, skip: true,
                    expand: true, count: true, apply: false, search: false, compute: false,
                ),
            ),
            '21' => new FMVersionInfo(
                major: FMVersionMajor::V21,
                name: 'Claris FileMaker 2024',
                releaseYear: 2024,
                internalVersion: '21.x',
                status: FMVersionStatus::SUPPORTED,
                odataProtocolVersion: ODataProtocolVersion::V4_01,
                features: new FMFeatureFlags(
                    serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
                    recordCrud: true, recordReferences: true, crossJoin: true, batch: true,
                    scripts: true, scriptsByFmsid: true, scriptListing: false,
                    containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
                    schemaModification: true, webhooks: false, webhookQueryHeaders: false,
                    applyAggregation: false, typeCasting: true, parameterizedFilters: true,
                    simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
                    metadataFiltering: false, immutableIdUrls: false,
                    fmComment: true, aiAnnotation: true, computedAnnotation: false,
                    serverVersionAnnotation: false, enrichedFmComment: false,
                    authBasic: true, authOAuth: true,
                ),
                queryOptions: new FMQueryOptionFlags(
                    filter: true, select: true, orderby: true, top: true, skip: true,
                    expand: true, count: true, apply: false, search: false, compute: false,
                ),
            ),
            '22' => new FMVersionInfo(
                major: FMVersionMajor::V22,
                name: 'Claris FileMaker 2025',
                releaseYear: 2025,
                internalVersion: '22.x',
                status: FMVersionStatus::SUPPORTED,
                odataProtocolVersion: ODataProtocolVersion::V4_01,
                features: new FMFeatureFlags(
                    serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
                    recordCrud: true, recordReferences: true, crossJoin: true, batch: true,
                    scripts: true, scriptsByFmsid: true, scriptListing: false,
                    containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
                    schemaModification: true, webhooks: true, webhookQueryHeaders: true,
                    applyAggregation: true, typeCasting: true, parameterizedFilters: true,
                    simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
                    metadataFiltering: true, immutableIdUrls: false,
                    fmComment: true, aiAnnotation: true, computedAnnotation: false,
                    serverVersionAnnotation: false, enrichedFmComment: false,
                    authBasic: true, authOAuth: true,
                ),
                queryOptions: new FMQueryOptionFlags(
                    filter: true, select: true, orderby: true, top: true, skip: true,
                    expand: true, count: true, apply: true, search: false, compute: false,
                ),
            ),
            '26' => new FMVersionInfo(
                major: FMVersionMajor::V26,
                name: 'Claris FileMaker 2026',
                releaseYear: 2026,
                internalVersion: '26.x',
                status: FMVersionStatus::CURRENT,
                odataProtocolVersion: ODataProtocolVersion::V4_01,
                features: new FMFeatureFlags(
                    serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
                    recordCrud: true, recordReferences: true, crossJoin: true, batch: true,
                    scripts: true, scriptsByFmsid: true, scriptListing: true,
                    containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
                    schemaModification: true, webhooks: true, webhookQueryHeaders: true,
                    applyAggregation: true, typeCasting: true, parameterizedFilters: true,
                    simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
                    metadataFiltering: true, immutableIdUrls: true,
                    fmComment: true, aiAnnotation: true, computedAnnotation: true,
                    serverVersionAnnotation: true, enrichedFmComment: true,
                    authBasic: true, authOAuth: true,
                ),
                queryOptions: new FMQueryOptionFlags(
                    filter: true, select: true, orderby: true, top: true, skip: true,
                    expand: true, count: true, apply: true, search: false, compute: false,
                ),
            ),
            'future' => new FMVersionInfo(
                major: FMVersionMajor::FUTURE,
                name: 'Future / next',
                releaseYear: null,
                internalVersion: 'unknown',
                status: FMVersionStatus::FUTURE,
                odataProtocolVersion: ODataProtocolVersion::V4_01,
                features: new FMFeatureFlags(
                    serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
                    recordCrud: true, recordReferences: true, crossJoin: true, batch: true,
                    scripts: true, scriptsByFmsid: true, scriptListing: true,
                    containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
                    schemaModification: true, webhooks: true, webhookQueryHeaders: true,
                    applyAggregation: true, typeCasting: true, parameterizedFilters: true,
                    simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
                    metadataFiltering: true, immutableIdUrls: true,
                    fmComment: true, aiAnnotation: true, computedAnnotation: true,
                    serverVersionAnnotation: true, enrichedFmComment: true,
                    authBasic: true, authOAuth: true,
                ),
                queryOptions: new FMQueryOptionFlags(
                    filter: true, select: true, orderby: true, top: true, skip: true,
                    expand: true, count: true, apply: true, search: false, compute: false,
                ),
            ),
        ];
    }

    /**
     * Check if a feature is available in a given version.
     *
     * @param string $version Major version string (e.g. "20", "26", "future")
     * @param string $feature  camelCase feature name (e.g. "webhooks", "scriptsByFmsid")
     */
    public static function hasFeature(string $version, string $feature): bool
    {
        $matrix = self::matrix();
        $info = $matrix[$version] ?? null;
        if ($info === null) {
            return false;
        }

        return $info->features->has($feature);
    }

    /**
     * Check if a query option is available in a given version.
     *
     * @param string $version Major version string (e.g. "20", "26")
     * @param string $option   camelCase option name (e.g. "filter", "apply")
     */
    public static function hasQueryOption(string $version, string $option): bool
    {
        $matrix = self::matrix();
        $info = $matrix[$version] ?? null;
        if ($info === null) {
            return false;
        }

        return $info->queryOptions->has($option);
    }

    /**
     * Get the minimum version that supports a given feature, or null.
     *
     * @param string $feature camelCase feature name
     */
    public static function minVersionForFeature(string $feature): ?string
    {
        $matrix = self::matrix();
        foreach (self::VERSION_ORDER as $v) {
            $info = $matrix[$v] ?? null;
            if ($info !== null && $info->features->has($feature)) {
                return $v;
            }
        }

        return null;
    }

    /**
     * Exact point-release registry keyed by canonical camelCase feature key.
     *
     * Keys are shared with the JSON manifest and the TypeScript/Python packages.
     *
     * @return array<string, FMFeatureRelease>
     */
    public static function featureReleases(): array
    {
        return [
            'applyCount' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::CAPABILITY,
                minVersion: '26.1.1',
                summary: 'Supports aggregate($count as Alias) in the $apply query option.',
                notes: 'Live validation returned the alias value plus an <alias>@type key.',
            ),
            'applyTransformationChaining' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::CAPABILITY,
                minVersion: '26.1.1',
                summary: 'Supports chained $apply transformation operations: aggregate(), groupby(), filter(), top(), and orderby().',
                notes: 'Official documentation states a maximum of three transformations; live validation observed successful four- and five-operation chains. Treat three as the portable documented limit.',
            ),
            'nestedExpand' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::CAPABILITY,
                minVersion: '26.1.1',
                summary: 'Supports nested $expand operations one level further inside an expand clause.',
            ),
            'expandCount' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::CAPABILITY,
                minVersion: '26.1.1',
                summary: 'Supports $count=true inside $expand and returns related counts as <navigation>@count properties.',
                notes: 'Shape confirmed by live validation.',
            ),
            'fieldDisplayNames' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::CAPABILITY,
                minVersion: '26.1.1',
                summary: 'Supports custom field display names configured with the fm_odata FileMaker Pro field option for both input and output.',
                notes: 'Live validation shows display names are metadata Property names, response keys use display names, and original names may remain input aliases. No display-name annotation is emitted.',
            ),
            'webhookDeleteAll' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::CAPABILITY,
                minVersion: '26.1.1',
                summary: 'Adds POST /{database}/Webhook.DeleteAll to delete all webhooks defined for a database; not valid inside $batch.',
            ),
            'webhookClosedDatabaseAccess' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::CAPABILITY,
                minVersion: '26.1.1',
                summary: 'Webhook.GetAll and Webhook.DeleteAll can work when the database is closed or unavailable if credentials match the webhook creator account.',
                notes: 'Mismatch returns error -1064. Other webhook operations require an open database.',
            ),
            'webhookInvokeResetsFailedAttempts' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::BEHAVIOR_FIX,
                minVersion: '26.1.1',
                summary: 'A successful Webhook.Invoke(id) clears the webhook failedAttempts counter.',
            ),
            'patchMaxPageSize' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::BEHAVIOR_FIX,
                minVersion: '26.1.1',
                summary: 'PATCH requests process Prefer maxpagesize and return Preference-Applied for it.',
                notes: 'Live validation: both maxpagesize=1 and odata.maxpagesize=1 were accepted and normalized to Preference-Applied: odata.maxpagesize=1. The response was limited, but all matching records were still updated; do not use this as a write-safety limit.',
            ),
            'groupbyCountAllGroups' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::BEHAVIOR_FIX,
                minVersion: '26.1.1',
                summary: 'When grouped $apply results use count output, the count equals the number of groups returned rather than only the first group.',
                notes: 'Release notes describe this as $apply=groupby with @count=true.',
            ),
            'crossJoinOrderBy' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::BEHAVIOR_FIX,
                minVersion: '26.1.1',
                summary: '$orderby in a $crossjoin request no longer causes the request to fail.',
            ),
            'postOmitsSummaryFields' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::BEHAVIOR_FIX,
                minVersion: '26.1.1',
                summary: 'POST responses no longer include summary field contents.',
            ),
            'postDecimalPrecision' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::BEHAVIOR_FIX,
                minVersion: '26.1.1',
                summary: 'POST requests no longer round decimal values to six significant digits.',
            ),
            'crossJoinApply' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::BEHAVIOR_FIX,
                minVersion: '26.1.1',
                summary: '$apply in $crossjoin requests is no longer silently ignored.',
                notes: 'The $apply guide still documents restrictions for orderby() and top() before aggregation with $crossjoin.',
            ),
            'concurrentSameTableQueryPerformance' => new FMFeatureRelease(
                kind: FMFeatureReleaseKind::PERFORMANCE_FIX,
                minVersion: '26.1.1',
                summary: 'Improved query performance when operating on the same table as a long-running concurrent OData call.',
            ),
        ];
    }

    /**
     * Canonical exact point-release keys.
     *
     * @return list<string>
     */
    public static function featureReleaseKeys(): array
    {
        return [
            'applyCount',
            'applyTransformationChaining',
            'nestedExpand',
            'expandCount',
            'fieldDisplayNames',
            'webhookDeleteAll',
            'webhookClosedDatabaseAccess',
            'webhookInvokeResetsFailedAttempts',
            'patchMaxPageSize',
            'groupbyCountAllGroups',
            'crossJoinOrderBy',
            'postOmitsSummaryFields',
            'postDecimalPrecision',
            'crossJoinApply',
            'concurrentSameTableQueryPerformance',
        ];
    }

    /** Parse an exact major.minor.patch version string, or return null. */
    public static function parseVersionParts(string $raw): ?FMVersionParts
    {
        return FMVersionParts::parse($raw);
    }

    /** Compare exact version parts, returning negative, zero, or positive. */
    public static function compareVersionParts(FMVersionParts $a, FMVersionParts $b): int
    {
        return $a->compareTo($b);
    }

    /** Check whether an exact server version supports a point-release entry. */
    public static function hasFeatureRelease(?FMVersionParts $version, string $key): bool
    {
        if ($version === null) {
            return false;
        }
        $release = self::featureReleases()[$key] ?? null;
        if ($release === null) {
            return false;
        }
        $minimum = FMVersionParts::parse($release->minVersion);
        if ($minimum === null) {
            return false;
        }

        return $version->compareTo($minimum) >= 0;
    }

    /** Get the exact minimum version for a point-release entry, or null. */
    public static function minVersionForFeatureRelease(string $key): ?string
    {
        $release = self::featureReleases()[$key] ?? null;

        return $release?->minVersion;
    }

}
