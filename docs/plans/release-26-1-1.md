# Release Plan: FileMaker Server 26.1.1 OData Feature Support

> **Status:** historical planning input for the 26.1.1 spec update. This document was originally drafted for downstream implementation work. The canonical spec outcome is in `docs/12-version-deltas.md`, `schema/fms-odata-capabilities.json`, and the spec packages. Exact-release gates use minimum version `26.1.1`; early draft snippets in this file that use patch `0` are superseded.

## Overview

This plan addresses the new OData features and fixes introduced in FileMaker Server 26.1.1 (and 26.1.x family). The goal is to update the `fms-odata-*` project to:

1. **Detect FileMaker Server 26.1.1** correctly via version parsing
2. **Expose new OData capabilities** through feature flags and tool enhancements
3. **Update the feature compatibility matrix** with new 26.1.1+ features
4. **Add/adjust tools** to leverage the new capabilities where applicable

---

## Current State (v0.9.7)

- Project version: **0.9.7**
- Latest supported FM Server version in feature matrix: **26.0.0** (for `metadata_comments`, `script_metadata`, `field_id_in_metadata`)
- 42 tools total (36 standard + 6 optional schema editing)
- Version detection parses `ProductVersion` annotation and `ServerVersion` annotation

---

## Part 1: Version Detection Updates

### 1.1 Update `src/fm-version.ts` — Feature Matrix

Add new feature entries for 26.1.1 capabilities. Each feature needs:
- `minVersion`: `{ major: 26, minor: 1, patch: 1, raw: "26.1.1" }` (since features released in 26.1.1)
- `description`: Human-readable feature description
- `fallback`: What happens on older servers

**New Feature Flags to Add:**

```typescript
// $apply enhancements
apply_count_aggregate: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "$count in aggregate function of $apply query option",
  fallback: "Count not available in server-side $apply aggregate; client-side fallback computes count",
},
apply_chained_transformations: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "$apply supports chaining up to three transformation operations",
  fallback: "Single $apply operation only; multi-step pipelines require client-side processing",
},
apply_nested_expand_count: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "Nested $expand with $count=true to return related record counts",
  fallback: "Expand without count; related record counts require separate queries",
},

// Custom field display names
custom_field_display_names: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "Custom field display names for both output and input (FileMaker Pro advanced field options)",
  fallback: "Standard field names used; display names not available in metadata or requests",
},

// Webhook management
webhook_delete_all: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "Delete all webhooks defined for a database via OData",
  fallback: "Webhooks must be deleted individually by ID",
},
webhook_get_all_closed_db: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "Webhook.GetAll works when database is closed/unavailable (with creator credentials)",
  fallback: "Requires database to be open on the host",
},
webhook_delete_all_closed_db: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "Webhook.DeleteAll works when database is closed/unavailable (with creator credentials)",
  fallback: "Requires database to be open on the host",
},
webhook_invoke_clears_failures: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "Webhook.Invoke(id) clears failedAttempts counter, re-enabling exceeded webhooks",
  fallback: "Failed attempts counter not cleared automatically; manual intervention needed",
},

// PATCH with maxpagesize
patch_maxpagesize: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "PATCH requests support Prefer: maxpagesize header; response includes Preference-Applied: maxpagesize",
  fallback: "PATCH updates all matching records without pagination limit",
},

// $apply groupby count fix
apply_groupby_count_fixed: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "$apply=groupby with @count=true returns correct group count (not just first group)",
  fallback: "Count may reflect only first group on older servers",
},

// $crossjoin fixes
crossjoin_orderby_fixed: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "$orderby in $crossjoin requests no longer causes failures",
  fallback: "$orderby not supported in $crossjoin on older servers",
},
crossjoin_apply_fixed: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "$apply in $crossjoin requests is no longer silently ignored",
  fallback: "$apply silently ignored in $crossjoin on older servers",
},

// POST fixes
post_summary_fields_excluded: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "OData POST response no longer includes summary field contents",
  fallback: "Summary fields included in POST response on older servers",
},
post_decimal_precision_fixed: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "OData POST no longer rounds decimal values to six significant digits",
  fallback: "Decimals rounded to 6 significant digits on older servers",
},

// Performance fix
concurrent_query_performance: {
  minVersion: { major: 26, minor: 1, patch: 0, raw: "26.1.1" },
  description: "Improved OData query performance when operating on same table as long-running call",
  fallback: "Queries on same table as long-running call may be slower on older servers",
},
```

### 1.2 Update Version Parsing (if needed)

The existing `parseServerVersion` function should already handle 26.1.x versions since it parses the first three numeric components (major.minor.patch). No changes needed unless 26.1.x introduces a new annotation format.

**Verify**: Check if 26.1.x uses a different `ServerVersion` string format (e.g., "OData Engine 26.1.1" vs "OData Engine 26.0.1"). The current regex `/Term\s*=\s*["']ServerVersion["'][^>]*String\s*=\s*["']([^"']+)["']/i` with `parseVersionString` should handle this.

---

## Part 2: Tool Enhancements

### 2.1 `fm_odata_aggregate` — $apply Enhancements

**New capabilities to support:**
- `$count` in aggregate function of `$apply`
- Chained transformations (up to 3 operations)
- Nested `$expand` with `$count=true`

**Changes needed:**
1. Update `ODataParser.buildApplyExpression()` to support:
   - `count` as an aggregate method (add to existing methods)
   - Chained transformations: `filter(...)/groupby(...)/aggregate(...)` etc.
   - Nested expand with count in `$apply` context

2. Update tool schema in `src/tools/odata.ts`:
   - Add `count` to `method` enum
   - Add optional `transformations` array for chained operations
   - Add `expand` parameter for nested expand with count

3. Version-gate new features using `isFeatureSupported(version, 'apply_chained_transformations')` etc.

### 2.2 `fm_odata_query_records` / `fm_odata_query_all_records` — Nested $expand with $count

**Changes needed:**
1. Update query parameter building to support `$expand=NavigationProperty($count=true)` syntax
2. Version-gate with `apply_nested_expand_count` feature flag
3. Update response parsing to include `@odata.count` in expanded navigation properties

### 2.3 Webhook Tools — New Webhook Management

**New tools to add in `src/tools/odata.ts`:**

```typescript
// fm_odata_delete_all_webhooks
// DELETE /Webhooks — deletes all webhooks for the database
// Works when database is closed if credentials match creator

// fm_odata_invoke_webhook
// POST /Webhooks({id})/Invoke — invokes a specific webhook
// Clears failedAttempts counter on success
```

**Existing webhook tools** (if any) should be updated to note the closed-database capability.

### 2.4 PATCH Requests — `Prefer: maxpagesize` Support

**Changes needed in `src/odata-client.ts`:**
1. Add optional `maxPageSize` parameter to `updateRecord` / `updateRecords` methods
2. When provided, send `Prefer: maxpagesize={n}` header
3. Parse `Preference-Applied: maxpagesize` response header
4. Update tool schemas to accept `maxPageSize` option

### 2.5 Custom Field Display Names

**Changes needed:**
1. Update `ODataParser.parseMetadataForFields()` to extract display name annotations from `$metadata`
2. New annotation to look for: likely `com.filemaker.odata.DisplayName` or similar
3. Include `displayName` in `FieldInfo` interface
4. Update `fm_odata_describe_table` and `fm_odata_describe_sessions` to surface display names
5. For input: allow field references by display name in `$filter`/`$select` (requires name→displayName map)

---

## Part 3: Test Updates

### 3.1 Unit Tests (`tests/unit/fm-version.test.ts`)

Add test cases for:
- Parsing 26.1.x version strings (ProductVersion and ServerVersion annotations)
- New feature flags in `isFeatureSupported` and `featureWarning`
- `buildFeatureReport` includes all new features

### 3.2 Aggregate Tests

Add tests for:
- `count` aggregate method (client-side fallback and server-side)
- Chained transformations in `$apply`
- Nested expand with count

### 3.3 Webhook Tests

Add tests for:
- `fm_odata_delete_all_webhooks` tool routing
- `fm_odata_invoke_webhook` tool routing
- Version gating for closed-database operations

### 3.4 PATCH maxpagesize Tests

Add tests for:
- `maxPageSize` parameter on update tools
- Header sending and response parsing

---

## Part 4: Documentation Updates

### 4.1 CHANGELOG.md

Add new entry for v0.9.8 (or v0.10.0 if significant):

```markdown
## [0.9.8] - 2026-12-XX

### Added

- **FileMaker Server 26.1.1 OData feature support** — New feature flags and tool enhancements for:
  - `$count` in `$apply` aggregate, chained transformations (up to 3), nested `$expand` with `$count=true`
  - Custom field display names for input/output via advanced field options
  - Webhook management: delete all webhooks, invoke webhook (clears failure counter), GetAll/DeleteAll work on closed DB with creator credentials
  - PATCH requests now support `Prefer: maxpagesize` header with `Preference-Applied` response
- **New tools**: `fm_odata_delete_all_webhooks`, `fm_odata_invoke_webhook`

### Fixed

- **Version detection** — Recognizes FileMaker Server 26.1.x versions
- **$apply groupby count** — Server-side count now reflects all groups (FM 26.1+)
- **$crossjoin** — $orderby and $apply now work correctly in crossjoin (FM 26.1+)
- **POST responses** — Summary fields excluded, decimal precision preserved (FM 26.1+)
- **Query performance** — Concurrent queries on same table as long-running call no longer blocked (FM 26.1+)

### Changed

- **Feature matrix** — Added 15+ new feature flags gated at FM Server 26.1.1
- **Aggregate tool** — Added `count` method, chained transformations, nested expand support
- **Query tools** — Nested `$expand` with `$count=true` support
- **Update tools** — Optional `maxPageSize` parameter for pagination-limited PATCH
```

### 4.2 ROADMAP.md

Update version history table and "In Progress" section.

### 4.3 CLAUDE.md

Update tool count (44 tools: +2 webhook tools), version references, and any new environment variables.

---

## Part 5: Version Bump & Release

### 5.1 Package Version

Update `package.json`:
- `0.9.7` → `0.9.8` (patch for new features + fixes) or `0.10.0` (minor for significant feature additions)

Given the number of new features, **0.10.0** is more appropriate (semver minor for new functionality).

### 5.2 Build & Test

```bash
npm run build
npm run typecheck
npm test
npm run lint  # alias for typecheck
```

### 5.3 Pre-publish Checklist

- [ ] All tests pass
- [ ] TypeScript compiles without errors
- [ ] CHANGELOG.md updated
- [ ] ROADMAP.md updated
- [ ] CLAUDE.md updated
- [ ] Package version bumped
- [ ] No security vulnerabilities (`npm audit --omit=dev`)

---

## Implementation Priority Order

| Priority | Task | Effort |
|----------|------|--------|
| **P0** | Update `FM_FEATURE_MATRIX` in `fm-version.ts` with 15 new features | 30 min |
| **P0** | Add test cases for 26.1.x version parsing and new features | 1 hour |
| **P1** | Add `fm_odata_delete_all_webhooks` and `fm_odata_invoke_webhook` tools | 2 hours |
| **P1** | Update `fm_odata_aggregate` for count, chained transforms, nested expand | 3 hours |
| **P1** | Update query tools for nested `$expand` with `$count=true` | 2 hours |
| **P1** | Add `maxPageSize` support to PATCH/update tools | 2 hours |
| **P2** | Custom field display names in metadata parsing | 2 hours |
| **P2** | Update CHANGELOG, ROADMAP, CLAUDE.md | 1 hour |
| **P2** | Version bump, build, test, publish prep | 30 min |

**Total estimated effort: ~12-14 hours**

---

## File Changes Summary

### Core Files to Modify

1. **`src/fm-version.ts`** — Feature matrix, version parsing verification
2. **`src/tools/odata.ts`** — New webhook tools, aggregate enhancements, query enhancements, PATCH maxpagesize
3. **`src/odata-client.ts`** — HTTP methods for webhook ops, PATCH header support, apply expression building
4. **`src/odata-parser.ts`** — Metadata parsing for display names, apply expression enhancements
5. **`src/tools/index.ts`** — Tool registry (auto-picks up from odata.ts)

### Test Files to Modify

1. **`tests/unit/fm-version.test.ts`** — New version fixtures, feature matrix tests
2. **`tests/unit/odata-client.test.ts`** — Webhook methods, PATCH headers, apply expressions
3. **`tests/unit/odata-parser.test.ts`** — Display name parsing, apply expression parsing
4. **`tests/unit/tool-routing.test.ts`** — New tool routing

### Documentation Files

1. **`CHANGELOG.md`** — New release entry
2. **`ROADMAP.md`** — Updated timeline and features
3. **`CLAUDE.md`** — Tool count, version references

---

## Verification Checklist

After implementation, verify:

- [ ] `npm test` passes (all 473+ existing tests + new tests)
- [ ] `npm run typecheck` passes
- [ ] `npm run build` produces clean `dist/`
- [ ] `fm_odata_get_server_version` reports 26.1.x correctly with new feature flags
- [ ] New tools appear in `tools/list` when connected to 26.1+ server
- [ ] Feature warnings appear appropriately on older servers
- [ ] No regression in existing functionality

---

## Notes for Worker Agent

1. **Start with Part 1** (feature matrix + tests) — this is the foundation
2. **Use existing patterns** — follow the code style in `fm-version.ts`, `odata-client.ts`, `tools/odata.ts`
3. **Version-gate everything** — use `isFeatureSupported(version, 'feature_name')` and `featureWarning()`
4. **Test-driven** — write tests first for each new feature, then implement
5. **Don't break backward compatibility** — all new features must have fallbacks
6. **Check CLAUDE.md "Known FileMaker OData limitations"** — ensure new features don't conflict with known unsupported features

---

## References

- FileMaker Server 26.1.1 Release Notes: https://help.claris.com/en/server-release-notes/content/index.html#26.1.1
- FileMaker OData API Guide: https://help.claris.com/en/fms-odata-api-guide/
- Current feature matrix: `src/fm-version.ts` lines 28-69
- Current tests: `tests/unit/fm-version.test.ts`