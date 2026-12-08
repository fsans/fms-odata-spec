/**
 * FileMaker Server version identifiers and feature flags.
 *
 * @see docs/12-version-deltas.md
 */

/** FileMaker Server version major numbers. */
export type FMVersionMajor = '20' | '21' | '22' | '26' | 'future';

/** Human-readable version names. */
export const FM_VERSION_NAMES: Record<FMVersionMajor, string> = {
  '20': 'Claris FileMaker 2023',
  '21': 'Claris FileMaker 2024',
  '22': 'Claris FileMaker 2025',
  '26': 'Claris FileMaker 2026',
  future: 'Future / next',
};

/** Version status. */
export type FMVersionStatus = 'supported' | 'current' | 'future';

/**
 * OData protocol version implemented by FileMaker.
 *
 * v20.x implements OData 4.0. v21.x onward implements partial OData 4.01
 * at intermediate conformance level with some exceptions.
 */
export const ODATA_PROTOCOL_VERSION = '4.01' as const;

/** OData conformance level. */
export const ODATA_CONFORMANCE_LEVEL = 'intermediate' as const;

/** Default server-driven page size (records per page). */
export const DEFAULT_PAGE_SIZE = 10000;

/** Feature flags for a specific FileMaker Server version. */
export interface FMFeatureFlags {
  serviceDocument: boolean;
  metadata: boolean;
  databaseListing: boolean;
  tableListing: boolean;
  recordCRUD: boolean;
  recordReferences: boolean;
  crossJoin: boolean;
  batch: boolean;
  scripts: boolean;
  scriptsByFMSID: boolean;
  scriptListing: boolean;
  containerBinaryUpload: boolean;
  containerBase64Upload: boolean;
  containerDownload: boolean;
  schemaModification: boolean;
  webhooks: boolean;
  webhookQueryHeaders: boolean;
  applyAggregation: boolean;
  typeCasting: boolean;
  parameterizedFilters: boolean;
  simplifiedQuerySyntax: boolean;
  nestedQueries: boolean;
  batchPreferenceInheritance: boolean;
  metadataFiltering: boolean;
  immutableIdUrls: boolean;
  fmComment: boolean;
  aiAnnotation: boolean;
  computedAnnotation: boolean;
  serverVersionAnnotation: boolean;
  enrichedFMComment: boolean;
  authBasic: boolean;
  authOAuth: boolean;
}

/** Query option availability for a specific version. */
export interface FMQueryOptionFlags {
  $filter: boolean;
  $select: boolean;
  $orderby: boolean;
  $top: boolean;
  $skip: boolean;
  $expand: boolean;
  $count: boolean;
  $apply: boolean;
  $search: boolean;
  $compute: boolean;
}

/** OData protocol version for a specific FileMaker Server version. */
export type ODataProtocolVersion = '4.0' | '4.01';

/** Complete version descriptor. */
export interface FMVersionInfo {
  major: FMVersionMajor;
  name: string;
  releaseYear: number | null;
  internalVersion: string;
  status: FMVersionStatus;
  odataProtocolVersion: ODataProtocolVersion;
  features: FMFeatureFlags;
  queryOptions: FMQueryOptionFlags;
}

/**
 * Feature flag matrix across all supported versions.
 * Import this to programmatically check feature availability.
 */
export const FM_VERSION_MATRIX: Record<FMVersionMajor, FMVersionInfo> = {
  '20': {
    major: '20',
    name: 'Claris FileMaker 2023',
    releaseYear: 2023,
    internalVersion: '20.x',
    status: 'supported',
    odataProtocolVersion: '4.0',
    features: {
      serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
      recordCRUD: true, recordReferences: true, crossJoin: true, batch: true,
      scripts: true, scriptsByFMSID: false, scriptListing: false,
      containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
      schemaModification: true, webhooks: false, webhookQueryHeaders: false,
      applyAggregation: false, typeCasting: false, parameterizedFilters: false,
      simplifiedQuerySyntax: false, nestedQueries: false, batchPreferenceInheritance: false,
      metadataFiltering: false, immutableIdUrls: false,
      fmComment: false, aiAnnotation: false, computedAnnotation: false,
      serverVersionAnnotation: false, enrichedFMComment: false,
      authBasic: true, authOAuth: false,
    },
    queryOptions: {
      $filter: true, $select: true, $orderby: true, $top: true, $skip: true,
      $expand: true, $count: true, $apply: false, $search: false, $compute: false,
    },
  },
  '21': {
    major: '21',
    name: 'Claris FileMaker 2024',
    releaseYear: 2024,
    internalVersion: '21.x',
    status: 'supported',
    odataProtocolVersion: '4.01',
    features: {
      serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
      recordCRUD: true, recordReferences: true, crossJoin: true, batch: true,
      scripts: true, scriptsByFMSID: true, scriptListing: false,
      containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
      schemaModification: true, webhooks: false, webhookQueryHeaders: false,
      applyAggregation: false, typeCasting: true, parameterizedFilters: true,
      simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
      metadataFiltering: false, immutableIdUrls: false,
      fmComment: true, aiAnnotation: true, computedAnnotation: false,
      serverVersionAnnotation: false, enrichedFMComment: false,
      authBasic: true, authOAuth: true,
    },
    queryOptions: {
      $filter: true, $select: true, $orderby: true, $top: true, $skip: true,
      $expand: true, $count: true, $apply: false, $search: false, $compute: false,
    },
  },
  '22': {
    major: '22',
    name: 'Claris FileMaker 2025',
    releaseYear: 2025,
    internalVersion: '22.x',
    status: 'supported',
    odataProtocolVersion: '4.01',
    features: {
      serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
      recordCRUD: true, recordReferences: true, crossJoin: true, batch: true,
      scripts: true, scriptsByFMSID: true, scriptListing: false,
      containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
      schemaModification: true, webhooks: true, webhookQueryHeaders: true,
      applyAggregation: true, typeCasting: true, parameterizedFilters: true,
      simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
      metadataFiltering: true, immutableIdUrls: false,
      fmComment: true, aiAnnotation: true, computedAnnotation: false,
      serverVersionAnnotation: false, enrichedFMComment: false,
      authBasic: true, authOAuth: true,
    },
    queryOptions: {
      $filter: true, $select: true, $orderby: true, $top: true, $skip: true,
      $expand: true, $count: true, $apply: true, $search: false, $compute: false,
    },
  },
  '26': {
    major: '26',
    name: 'Claris FileMaker 2026',
    releaseYear: 2026,
    internalVersion: '26.x',
    status: 'current',
    odataProtocolVersion: '4.01',
    features: {
      serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
      recordCRUD: true, recordReferences: true, crossJoin: true, batch: true,
      scripts: true, scriptsByFMSID: true, scriptListing: true,
      containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
      schemaModification: true, webhooks: true, webhookQueryHeaders: true,
      applyAggregation: true, typeCasting: true, parameterizedFilters: true,
      simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
      metadataFiltering: true, immutableIdUrls: true,
      fmComment: true, aiAnnotation: true, computedAnnotation: true,
      serverVersionAnnotation: true, enrichedFMComment: true,
      authBasic: true, authOAuth: true,
    },
    queryOptions: {
      $filter: true, $select: true, $orderby: true, $top: true, $skip: true,
      $expand: true, $count: true, $apply: true, $search: false, $compute: false,
    },
  },
  future: {
    major: 'future',
    name: 'Future / next',
    releaseYear: null,
    internalVersion: 'unknown',
    status: 'future',
    odataProtocolVersion: '4.01',
    features: {
      serviceDocument: true, metadata: true, databaseListing: true, tableListing: true,
      recordCRUD: true, recordReferences: true, crossJoin: true, batch: true,
      scripts: true, scriptsByFMSID: true, scriptListing: true,
      containerBinaryUpload: true, containerBase64Upload: true, containerDownload: true,
      schemaModification: true, webhooks: true, webhookQueryHeaders: true,
      applyAggregation: true, typeCasting: true, parameterizedFilters: true,
      simplifiedQuerySyntax: true, nestedQueries: true, batchPreferenceInheritance: true,
      metadataFiltering: true, immutableIdUrls: true,
      fmComment: true, aiAnnotation: true, computedAnnotation: true,
      serverVersionAnnotation: true, enrichedFMComment: true,
      authBasic: true, authOAuth: true,
    },
    queryOptions: {
      $filter: true, $select: true, $orderby: true, $top: true, $skip: true,
      $expand: true, $count: true, $apply: true, $search: false, $compute: false,
    },
  },
};

/** Check if a feature is available in a given version. */
export function hasFeature(version: FMVersionMajor, feature: keyof FMFeatureFlags): boolean {
  return FM_VERSION_MATRIX[version]?.features[feature] ?? false;
}

/** Check if a query option is available in a given version. */
export function hasQueryOption(version: FMVersionMajor, option: keyof FMQueryOptionFlags): boolean {
  return FM_VERSION_MATRIX[version]?.queryOptions[option] ?? false;
}

/** Get the minimum version that supports a given feature. */
export function minVersionForFeature(feature: keyof FMFeatureFlags): FMVersionMajor | null {
  const order: FMVersionMajor[] = ['20', '21', '22', '26'];
  for (const v of order) {
    if (FM_VERSION_MATRIX[v].features[feature]) return v;
  }
  return null;
}


/** Exact version parts used for point-release feature gates. */
export interface FMVersionParts {
  major: number;
  minor: number;
  patch: number;
}

/** Exact-release entry kind. */
export type FMFeatureReleaseKind = 'capability' | 'behavior-fix' | 'performance-fix';

/** A capability or behavior change introduced in an exact FileMaker Server point release. */
export interface FMFeatureRelease {
  /** Whether this entry is a new capability, a behavior fix, or a performance fix. */
  kind: FMFeatureReleaseKind;
  /** Minimum exact server version, in major.minor.patch form. */
  minVersion: string;
  /** Short machine/human-readable summary. */
  summary: string;
  /** Additional validation or implementation notes. */
  notes?: string;
}

/**
 * Exact point-release registry.
 *
 * This supplements FM_VERSION_MATRIX, which remains major-version based for
 * backward compatibility. Keys are canonical across the JSON manifest and all
 * language packages.
 */
export const FM_FEATURE_RELEASES = {
  applyCount: {
    kind: 'capability',
    minVersion: '26.1.1',
    summary: 'Supports aggregate($count as Alias) in the $apply query option.',
    notes: 'Live validation returned the alias value plus an <alias>@type key.',
  },
  applyTransformationChaining: {
    kind: 'capability',
    minVersion: '26.1.1',
    summary: 'Supports chained $apply transformation operations: aggregate(), groupby(), filter(), top(), and orderby().',
    notes: 'Official documentation states a maximum of three transformations; live validation observed successful four- and five-operation chains. Treat three as the portable documented limit.',
  },
  nestedExpand: {
    kind: 'capability',
    minVersion: '26.1.1',
    summary: 'Supports nested $expand operations one level further inside an expand clause.',
  },
  expandCount: {
    kind: 'capability',
    minVersion: '26.1.1',
    summary: 'Supports $count=true inside $expand and returns related counts as <navigation>@count properties.',
    notes: 'Shape confirmed by live validation.',
  },
  fieldDisplayNames: {
    kind: 'capability',
    minVersion: '26.1.1',
    summary: 'Supports custom field display names configured with the fm_odata FileMaker Pro field option for both input and output.',
    notes: 'Live validation shows display names are metadata Property names, response keys use display names, and original names may remain input aliases. No display-name annotation is emitted.',
  },
  webhookDeleteAll: {
    kind: 'capability',
    minVersion: '26.1.1',
    summary: 'Adds POST /{database}/Webhook.DeleteAll to delete all webhooks defined for a database; not valid inside $batch.',
  },
  webhookClosedDatabaseAccess: {
    kind: 'capability',
    minVersion: '26.1.1',
    summary: 'Webhook.GetAll and Webhook.DeleteAll can work when the database is closed or unavailable if credentials match the webhook creator account.',
    notes: 'Mismatch returns error -1064. Other webhook operations require an open database.',
  },
  webhookInvokeResetsFailedAttempts: {
    kind: 'behavior-fix',
    minVersion: '26.1.1',
    summary: 'A successful Webhook.Invoke(id) clears the webhook failedAttempts counter.',
  },
  patchMaxPageSize: {
    kind: 'behavior-fix',
    minVersion: '26.1.1',
    summary: 'PATCH requests process Prefer maxpagesize and return Preference-Applied for it.',
    notes: 'Live validation: both maxpagesize=1 and odata.maxpagesize=1 were accepted and normalized to Preference-Applied: odata.maxpagesize=1. The response was limited, but all matching records were still updated; do not use this as a write-safety limit.',
  },
  groupbyCountAllGroups: {
    kind: 'behavior-fix',
    minVersion: '26.1.1',
    summary: 'When grouped $apply results use count output, the count equals the number of groups returned rather than only the first group.',
    notes: 'Release notes describe this as $apply=groupby with @count=true.',
  },
  crossJoinOrderBy: {
    kind: 'behavior-fix',
    minVersion: '26.1.1',
    summary: '$orderby in a $crossjoin request no longer causes the request to fail.',
  },
  postOmitsSummaryFields: {
    kind: 'behavior-fix',
    minVersion: '26.1.1',
    summary: 'POST responses no longer include summary field contents.',
  },
  postDecimalPrecision: {
    kind: 'behavior-fix',
    minVersion: '26.1.1',
    summary: 'POST requests no longer round decimal values to six significant digits.',
  },
  crossJoinApply: {
    kind: 'behavior-fix',
    minVersion: '26.1.1',
    summary: '$apply in $crossjoin requests is no longer silently ignored.',
    notes: 'The $apply guide still documents restrictions for orderby() and top() before aggregation with $crossjoin.',
  },
  concurrentSameTableQueryPerformance: {
    kind: 'performance-fix',
    minVersion: '26.1.1',
    summary: 'Improved query performance when operating on the same table as a long-running concurrent OData call.',
  },
} as const satisfies Record<string, FMFeatureRelease>;

/** Canonical exact-release keys. */
export type FMFeatureReleaseKey = keyof typeof FM_FEATURE_RELEASES;

/** Compare exact version parts. Returns negative, zero, or positive like a comparator. */
export function compareVersionParts(a: FMVersionParts, b: FMVersionParts): number {
  return (a.major - b.major) || (a.minor - b.minor) || (a.patch - b.patch);
}

/** Parse an exact major.minor.patch version string. Returns null when invalid. */
export function parseVersionParts(raw: string): FMVersionParts | null {
  const m = raw.trim().match(/^(\d+)\.(\d+)\.(\d+)$/);
  if (!m) return null;
  return {
    major: parseInt(m[1]!, 10),
    minor: parseInt(m[2]!, 10),
    patch: parseInt(m[3]!, 10),
  };
}

/** Check whether an exact server version supports a point-release entry. */
export function hasFeatureRelease(version: FMVersionParts | null | undefined, key: FMFeatureReleaseKey): boolean {
  if (!version) return false;
  const release = FM_FEATURE_RELEASES[key];
  const min = parseVersionParts(release.minVersion);
  if (!min) return false;
  return compareVersionParts(version, min) >= 0;
}

/** Get the exact minimum version for a point-release entry. */
export function minVersionForFeatureRelease(key: FMFeatureReleaseKey): string {
  return FM_FEATURE_RELEASES[key].minVersion;
}
