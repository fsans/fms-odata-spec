# @fms-odata/spec-ts

Shared TypeScript types and pure helpers for the Claris FileMaker Server OData
API specification. This package is types-first and transport-neutral: it does
not perform HTTP requests and has no runtime service dependency.

The canonical specification lives in the
[fms-odata-spec](https://github.com/fsans/fms-odata-spec) repository. Companion
packages exist for Python (`fms-odata-spec` on PyPI) and PHP
(`fsans/fms-odata-spec-php` on Packagist).

## Install

```bash
npm install @fms-odata/spec-ts
```

## Contents

- Major-version feature and query-option matrices for FileMaker Server 20,
  21, 22, and 26.
- Exact point-release feature gates introduced in FileMaker Server 26.1.1.
- Endpoint descriptors for discovery, metadata, CRUD, batch, scripts,
  containers, schema modification, and webhooks.
- Query option, `$apply`, `$expand`, metadata, script, container, batch,
  webhook, schema, and error types.
- Pure helpers for version comparison, endpoint filtering, literal formatting,
  script response parsing, webhook paths, and container MIME/disposition
  handling.

## Exact 26.1.1 feature gates

```ts
import {
  FM_FEATURE_RELEASES,
  getEndpointsForServerVersion,
  hasFeatureRelease,
  parseVersionParts,
} from '@fms-odata/spec-ts';

const version = parseVersionParts('26.1.1');

hasFeatureRelease(version, 'applyCount'); // true
hasFeatureRelease(version, 'webhookDeleteAll'); // true
FM_FEATURE_RELEASES.patchMaxPageSize.minVersion; // '26.1.1'

const endpoints = getEndpointsForServerVersion(version!);
```

Canonical exact-release keys are shared with the JSON capability manifest and
the Python/PHP packages. Keys are camelCase, for example `applyCount`,
`applyTransformationChaining`, `nestedExpand`, `fieldDisplayNames`, and
`webhookDeleteAll`.

## 26.1.1 object models

```ts
import type {
  ApplyTransformation,
  CountAggregateExpression,
  ExpandClause,
} from '@fms-odata/spec-ts';

const count: CountAggregateExpression = {
  function: '$count',
  alias: 'RecordCount',
};

const chain: ApplyTransformation[] = [
  { type: 'aggregate', expressions: [count] },
  { type: 'filter', filter: 'RecordCount gt 0' },
];

const expand: ExpandClause = {
  navigationProperty: 'children',
  options: {
    count: true,
    expand: [{ navigationProperty: 'grandchildren' }],
  },
};
```

FileMaker Server 26.1.1 also supports custom field display names configured in
FileMaker Pro with the `fm_odata` field option. Display names become metadata
property names directly; original names may remain input aliases. No
display-name annotation is emitted.

## Important PATCH caveat

FileMaker Server 26.1.1 accepts both `Prefer: maxpagesize` and
`Prefer: odata.maxpagesize` on PATCH and returns `Preference-Applied`, but live
validation confirmed the preference limits only the records returned in the
PATCH response. It does **not** limit the number of records actually updated.
Do not use it as a write-safety mechanism.

## Version

Package version: `2.1.0`.

## License

MIT.
