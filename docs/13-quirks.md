# 13 — Quirks and Workarounds

This document captures real-world behaviors of the FileMaker OData API that differ from the official documentation or from standard OData expectations. These quirks were observed in the downstream wrapper repositories (`fms-odata-mcp`, `fms-odata-js`, `fms-odata-py`, `fms-odata-php`, and `fms-odata-webhooks`) and in production usage.

## URL encoding quirks

### Commas must not be percent-encoded

**Behavior**: FileMaker rejects `%2C` (percent-encoded comma) in `$select`, `$orderby`, and `$expand` query options.

**Workaround**: After URL-encoding query option values, un-encode commas. Most HTTP client libraries percent-encode commas by default; they must be explicitly preserved.

```javascript
// Wrong: $select=Company%2CWebsite
// Right: $select=Company,Website
```

### Dollar signs must not be percent-encoded

**Behavior**: FileMaker rejects `%24` (percent-encoded dollar sign) in system query option names.

**Workaround**: System query option names (`$filter`, `$select`, etc.) must retain their literal `$` character.

```javascript
// Wrong: %24filter=...
// Right: $filter=...
```

### Single quotes in string keys must be doubled

**Behavior**: OData requires single quotes inside string literals to be doubled.

**Workaround**: Escape single quotes as `''` in string key values.

```
// For the name O'Brien:
GET /Contacts('O''Brien')
```

### Spaces should be `%20`, not `+`

**Behavior**: FileMaker expects standard percent-encoding for spaces (`%20`), not the `+` form used in form-urlencoded encoding.

**Workaround**: Use `%20` for spaces in URLs.

## `/$count` suffix not supported

**Behavior**: The standard OData `/$count` suffix (e.g., `GET /Contacts/$count`) returns HTTP 400 Bad Request.

**Workaround**: Use the inline query option form: `GET /Contacts?$count=true`. To get only the count without records, combine with `$top=0`: `GET /Contacts?$count=true&$top=0`.

## Container download Accept header quirk

**Behavior**: Sending `Accept: application/octet-stream` for a container field download returns the stored filename as `text/plain`, NOT the binary data.

**Workaround**: Use `Accept: */*` (or omit the Accept header) for container downloads. Any value other than `application/octet-stream` returns the actual binary data.

## Auto-generated filename for container uploads

**Behavior**: When uploading binary container data without specifying a filename in `Content-Disposition`, FileMaker generates `Untitled.png` regardless of the actual content type. The binary data is correct; only the filename is wrong.

**Workaround**: Always pass an explicit filename in the `Content-Disposition` header.

```
Content-Disposition: inline; filename=myphoto.jpg
```

## HTTP Basic auth required (not Data API tokens)

**Behavior**: The FileMaker Data API (`/fmi/data/v1/`) uses a bearer token obtained via `POST /auth`. That token does NOT work with the OData API.

**Workaround**: OData requires HTTP Basic auth (FileMaker Server) or OAuth Bearer token (FileMaker Cloud). Do not attempt to reuse Data API tokens.

## Self-signed TLS certificates

**Behavior**: FileMaker Server deployments on LANs commonly use self-signed SSL certificates. Standard HTTP clients reject these by default.

**Workaround**: In development, configure the HTTP client to skip TLS verification. In Node.js, set `NODE_TLS_REJECT_UNAUTHORIZED=0` (never use in production). In Axios, use a custom `httpsAgent` with `rejectUnauthorized: false`. Always use proper certificates in production.

## Batch request GET ordering bug

**Behavior**: On some FileMaker Server versions (observed in 21.x and some later versions), GET operations placed before changesets in a batch request cause issues:
- GET operations before changesets may not be processed correctly.
- Multiple consecutive GETs may result in the last one being silently dropped.

**Workaround**: Place all changesets first, then GET operations at the end of the batch. Limit to one GET operation at the end, or accept potential loss of results.

## Date/time formatting

**Behavior**: FileMaker returns timestamps in UTC ISO-8601 format, with or without milliseconds depending on the version and field configuration.

**Workaround**: Parse both formats (with and without milliseconds). When sending dates, use ISO-8601 without milliseconds for maximum compatibility.

## OData-Version headers

**Behavior**: The OData spec mandates `OData-Version: 4.0` and `OData-MaxVersion: 4.0` headers. In practice, FileMaker Server 2026 accepts requests without them.

**Workaround**: Always send both headers per spec for correctness and forward compatibility, even though they're currently optional.

## Field name quoting

**Behavior**: Field names with special characters (spaces, underscores) must be enclosed in double-quotation marks in `$filter` and `$orderby`.

**Workaround**: Auto-quote field names containing spaces or special characters. On Claris 2026+, use FMFID instead of field names to avoid quoting issues entirely.

## Non-ASCII field names

**Behavior**: Non-ASCII field names (e.g., accented characters) can cause encoding issues in `$filter` expressions.

**Workaround**: On Claris 2026+, resolve non-ASCII field names to their FMFID (from `$metadata`) and use the ID in queries. On older versions, ensure proper UTF-8 encoding and double-quote the field name.

## Empty POST body for scripts without parameters

**Behavior**: When running a script without a parameter, the POST body must be completely empty. Some HTTP clients add a default `Content-Type: application/json` header even for empty bodies, which can cause issues.

**Workaround**: Explicitly omit the body and set `Content-Type` appropriately. Some clients may need to send `Content-Length: 0`.

## Script names with special characters

**Behavior**: OData does not support script names with special characters (`@`, `&`, `/`) or names beginning with a number.

**Workaround**: On Claris 2026+, use `Script.FMSID:<id>` instead of the script name. On older versions, rename the script to avoid special characters.

## Global fields are read-only

**Behavior**: FileMaker global fields cannot be updated via OData. Attempting to set a global field in a create or update operation is silently ignored or causes an error.

**Workaround**: Do not include global fields in create/update payloads. If global field values need to change, use a script.

## Repeating field syntax

**Behavior**: Repeating field values are accessed by specifying the repetition number in brackets.

**Workaround**: Use `FieldName[repetition]` syntax in both reads and writes:
- Read: `$select=QuarterlyTotals[1],QuarterlyTotals[2]`
- Write: `{"QuarterlyTotals[4]": 100}`

## Edm.Stream vs Edm.Binary for containers

**Behavior**: Different FileMaker Server versions emit different Edm types for container fields in `$metadata`:
- Some versions: `Edm.Stream`
- Some versions: `Edm.Binary`

**Workaround**: Metadata parsers must accept both types as indicating a container field.

## Content-Disposition format for non-ASCII filenames

**Behavior**: FileMaker accepts both unquoted and RFC 5987 formats for `Content-Disposition` filenames.

**Workaround**: For ASCII filenames, use: `Content-Disposition: inline; filename=name.png`. For non-ASCII filenames, use RFC 5987: `Content-Disposition: inline; filename*=UTF-8''<percent-encoded>`. Some clients send both forms; FileMaker accepts either.

## Script result envelope shape

**Behavior**: The script response uses a nested envelope, not flat string fields. The response is:

```json
{
  "scriptResult": {
    "code": 0,
    "resultParameter": "Hello World"
  }
}
```

The `scriptResult` field is an **object** (not a string) containing:
- `code` (number): Exit Script code (0 = success, non-zero = error)
- `resultParameter` (string): Text result from the Exit Script step

There is no top-level `scriptError` field — the error code lives inside `scriptResult.code`.

**Workaround**: Parse `scriptResult.code` and `scriptResult.resultParameter` from the nested object. Do not use `String()` on `scriptResult` — it will produce `"[object Object]"`. See [docs/06-scripts.md](06-scripts.md) for the full response specification.

## URL length limit

**Behavior**: The maximum URL length is influenced by OS, web server, and browser differences. Excessively long URLs (especially with complex `$filter` expressions) may fail.

**Workaround**: Limit URLs to 2,000 characters for cross-platform safety. For very complex filters, consider using batch requests or server-side scripts.

## `$apply` aggregate() parser bug (pre-26.1.1)

**Behavior**: Early FileMaker Server 2026 (26.0.x) observations failed to parse `aggregate(...)` transformation expressions, returning:

```json
{"error": {"code": "-1002", "message": "Error: parse failure in URL at: ')'"}}
```

The `$metadata` document advertised support for both `aggregate` and `groupby` transformations via the `Org.OData.Aggregation.V1.ApplySupportedDefaults` annotation, but only `groupby` worked in those observations.

**26.1.1 status**: this failure was not reproduced on a live FileMaker Server 26.1.1 server. `aggregate($count as RecordCount)`, grouped aggregation, and chained transformations returned successful responses.

**Workaround on affected pre-26.1.1 servers**: use `groupby((fields))` without aggregation instead of `aggregate(...)`. For counting records, use `$count=true` instead of `aggregate($count as total)`.

## Parentheses must not be percent-encoded in `$apply`

**Behavior**: FileMaker rejects `%28` and `%29` (percent-encoded parentheses) in `$apply` expressions. The `aggregate(...)` and `groupby((...))` syntax requires literal parentheses.

**Workaround**: After URL-encoding query option values, preserve literal `(` and `)` characters. This is analogous to the existing quirk where commas must not be percent-encoded.

```javascript
// Wrong:  $apply=groupby%28%28first_name%2Clast_name%29%29
// Right:  $apply=groupby((first_name,last_name))
```

## Single-field `groupby` may fail on pre-26.1.1 FMS v26

**Behavior**: On early FileMaker Server 2026 (26.0.x), `groupby((single_field))` with only one grouping field could fail with:

```json
{"error": {"code": "8309", "message": "All non-aggregated field references must be in the groupby clause."}}
```

**26.1.1 status**: this failure was not reproduced on a live FileMaker Server 26.1.1 server.

**Workaround on affected pre-26.1.1 servers**: include at least two fields in the `groupby` clause: `groupby((field1, field2))`.

## `id` field must be double-quoted in query options

**Behavior**: an unquoted `id` field name is rejected in `$filter` and `$select`, typically with error -1002:

```json
{"error": {"code": "-1002", "message": "Error: parse failure in URL at: '3280'"}}
```

Earlier revisions of this document stated that `id` could not be filtered on at all. That was incorrect.

**What works**: enclose the name in double quotes, as for other identifiers that need quoting.

- `$filter="id" eq 3280` (also verified: `ne`, `gt`, `ge`, `lt`, `le`, and combined with `and`)
- `$select="id"`
- `$orderby="id" desc`

String functions on a quoted `id` were not tested.

**Observed on**: FileMaker Server 26.1.1, verified with `fms-odata-mcp` live testing.

## `$batch` POST returns 204 No Content for creates

**Behavior**: When creating records via OData `$batch` (multipart/mixed), FileMaker returns `HTTP 204 No Content` for each successful POST sub-request within the changeset, with the header `Preference-Applied: return=minimal`. The created record data (including the new record ID) is NOT returned in the batch response.

Adding `Prefer: return=representation` — either at the batch level or inside individual sub-requests — does not change this behavior. FileMaker always returns `204` for batch POSTs.

This differs from standard OData `$batch` behavior, where POST sub-requests in a changeset should return `201 Created` with the created entity body (or at minimum, a `Location` header pointing to the new resource).

**Workaround**: When using `$batch` for creates, the response only indicates success/failure per record — not the created record IDs or data. If you need the created records back (e.g., to know the assigned IDs), use individual (non-batch) POST requests in parallel instead. The `parallel` strategy returns full created records with IDs.

**Observed on**: FileMaker Server 2026 (v26). Verified via `fms-odata-mcp` batch operations live testing.

## `Webhook.DeleteAll` returns HTTP 200 with an empty JSON body

**Behavior**: On FileMaker Server 26.1.1, a successful `POST /{database}/Webhook.DeleteAll` can return `HTTP 200 OK` with a JSON `Content-Type` and a completely empty body. This differs from `204 No Content`: the status is 200 and the content type implies JSON, but the body is not a valid JSON document because it is empty.

The behavior was observed while validating `Webhook.DeleteAll` against a database with no webhooks. Strict clients that parse every JSON-typed response body can therefore report a syntax or decode error even though the operation succeeded.

**Workaround**: treat any successful empty response body as "no representation," regardless of the JSON content type, in the same way as HTTP 204. Do not retry merely because the body is empty; use `Webhook.GetAll` if confirmation is needed.

**Observed on**: FileMaker Server 26.1.1. Fixed in `fms-odata-js` 0.5.0 and `fms-odata-py` 0.3.0; `fms-odata-php` already tolerates empty successful bodies.

## `$apply` chain length divergence in FMS 26.1.1

**Documented behavior**: the FileMaker OData guide states that `$apply` supports chaining up to three transformation operations separated by `/`.

**Observed behavior**: a live FileMaker Server 26.1.1 server accepted valid four- and five-operation chains and returned HTTP 200.

**Workaround/guidance**: treat three operations as the portable documented maximum. Do not rely on longer chains unless Claris updates the documentation or downstream code feature-detects the exact server behavior.

## PATCH maxpagesize does not limit writes in observed FMS 26.1.1

**Documented release-note behavior**: FMS 26.1.1 PATCH requests support `Prefer: maxpagesize` and return `Preference-Applied: maxpagesize`.

**Observed behavior**: live validation against FMS 26.1.1 found:

- Both `Prefer: maxpagesize=1` and `Prefer: odata.maxpagesize=1` were accepted.
- Successful responses returned `Preference-Applied: odata.maxpagesize=1`.
- A two-record filtered PATCH with page size 1 returned only one record in the response body.
- Both matching records were still modified in the database.
- No `@odata.nextLink` was returned in the one-record PATCH response.
- `$top=1` on collection PATCH did not limit the number of records updated either.

**Workaround/guidance**: never use maxpagesize or `$top` as a write-safety limit. Make the `$filter` itself precisely identify only the records that may be modified. Treat maxpagesize on PATCH as response-size behavior unless future Claris documentation or server behavior proves otherwise.

## Custom display names become metadata property names

**Behavior**: on FMS 26.1.1+, an `fm_odata` custom display name is emitted directly as the `$metadata` property name. There is no separate annotation that says "this is a display name" or maps the display name back to the original field name.

**Observed behavior**:

- Responses use the display-name key.
- Original names may still be accepted as input aliases in `$select`, `$filter`, and `$orderby`.
- Display names containing spaces must be double-quoted in query expressions.
- In one validation database, a renamed field produced both a valid FieldID-bearing display-name property and a residual original-name property with an incomplete `Type` and no FieldID annotation.

**Workaround/guidance**: use the FieldID/FMFID annotation as the canonical identity. Treat original-name compatibility entries without complete metadata as non-canonical. Quote display names in query syntax or use FMFID instead.

## Nested expand counts use `<navigation>@count` keys

**Behavior**: `$count=true` inside `$expand` returns a sibling property named `<navigation>@count` next to the expanded navigation property. It is not emitted as `@odata.count` inside the expanded array.

**Example shape**:

```json
{
  "email@count": 2,
  "email": [
    { "address": "..." }
  ]
}
```

**Workaround/guidance**: downstream parsers must preserve `@` in dynamically generated response keys and should not assume count metadata only appears as `@odata.count`.

## `$apply` count aliases may include `<alias>@type` keys

**Behavior**: `aggregate($count as RecordCount)` responses on FMS 26.1.1 include a `RecordCount@type` key alongside `RecordCount` in observed JSON responses.

**Workaround/guidance**: parsers should tolerate metadata-like keys ending in `@type` and should not treat them as business fields.

## `@nextLink` pagination and annotation names

**Annotation names depend on the requested OData version** (observed on FMS 26.1.1):

| Request | Annotations returned |
| ------- | -------------------- |
| No version headers, or `OData-MaxVersion: 4.01` | `@context`, `@count`, `@nextLink` |
| `OData-Version: 4.0` and `OData-MaxVersion: 4.0` | `@odata.context`, `@odata.count`, `@odata.nextLink` |

A client that reads only the `@odata.` names misses counts, and stops after the first page without any error. Read both. In the rest of this section, `@odata.nextLink` stands for either form.

**Behavior**: FileMaker Server emits `@odata.nextLink` in query responses when the result set exceeds the page size. The default page size is 10,000 records. The next link contains a `$skip` token for the next page.

Key observations:
- The next link URL is absolute (includes the full `https://host/fmi/odata/v4/...` path).
- When no `@odata.nextLink` is present (e.g., when the result set fits in one page), clients must fall back to manual `$skip`-based pagination if more records are needed.
- The `$skip` value in the next link is cumulative (not relative to the current page).
- `$top` controls the page size. If `$top` is not specified, the server defaults to 10,000.

**Workaround**: Pagination helpers should follow `@odata.nextLink` when present, and fall back to incrementing `$skip` by the page size when no next link is provided. Always cap the total records fetched to prevent excessive memory usage on large tables.

**Observed on**: FileMaker Server 2026 (v26). Verified via `fms-odata-mcp` `query_all_records` pagination helper live testing with the `Contacts` database.

## Entity keys are primary key values, not ROWIDs

**Behavior**: the value in `<table>(<key>)` is the table's primary key value. It can differ from the FileMaker `ROWID` (observed: key 3275, `ROWID` 19070). A table with several key fields produces a compound key in `@id`, for example `contact(3275,'<value>','<value>')`.

- A compound key, and the first key value alone, were both accepted for reading a record.
- `Webhook.Invoke` `rowIDs` are `ROWID` values: invoking with the `ROWID` delivered the record, invoking with the primary key delivered an empty `value` array. Read them with `$select=ROWID`.

**Observed on**: FileMaker Server 26.1.1.

## Creating through a navigation URL is not supported

**Behavior**: `POST /{database}/{table}({key})/{related}` fails with error -1009 ("Key not allowed for insert operation"), also when the relationship allows record creation. Parent keys in single, compound, and `ROWID` form, and `FMTID` table names, gave the same error. Claris documents only `GET` for navigation URLs. A deep insert (related records nested in the body) is rejected with -1012, and `contact@odata.bind` on create is silently ignored: the record is created unrelated.

**Workaround**: create the record in the related table, then `POST {table}({key})/{related}/$ref`. This is not atomic.

**Observed on**: FileMaker Server 26.1.1.

## `$ref` requires simple keys and reports success for no-ops

**Behavior**:

- Compound keys are rejected with error -1041 for both adding and deleting a reference.
- Adding a reference to a record that does not exist returns `204 No Content`.
- Deleting a reference between records that are not related returns `204 No Content`.

**Workaround**: verify the records, and the relationship, with `GET` requests before or after the `$ref` call.

**Observed on**: FileMaker Server 26.1.1.

## Field names that collide with table names

**Behavior**: in path positions, a field whose name matches a table (for example a `email` field when an `email` table exists), or is `id`, is read as a relationship or keyword.

- `GET {table}({key})/email/$value` fails (error -1019 or HTTP 400). Quoting the name does not help.
- `$select=address` on a navigation URL (`contact({key})/email?$select=address`) returns a different entity instead of the field.

**Workaround**: use the field ID (`FMFID:<n>`) in place of the name. Both cases work with it.

**Observed on**: FileMaker Server 26.1.1.

## Field `$value` rejects an `Accept` header naming `text/plain`

**Behavior**: `GET .../{field}/$value` with an `Accept` header that contains `text/plain` (alone or in a list) fails with error 406 ("Unexpected internal OData Provider error"), although the response type on success is `text/plain`.

**Workaround**: send `Accept: */*`, `application/json`, or no `Accept` header.

**Observed on**: FileMaker Server 26.1.1.

## `$crossjoin` result shape and option limits

**Behavior**:

- Without `$expand`, all fields of all tables are returned merged into one object, not only record references.
- Rows are flat. Same-named fields of different tables appear as repeated JSON keys, which standard JSON parsers silently collapse to the last one.
- A table referenced in `$filter` must also be listed in `$expand`, otherwise error 8309 can result.
- A top-level `$select` is rejected (error 8309); use `$select` inside `$expand`.
- The table list must not contain spaces.

**Observed on**: FileMaker Server 26.1.1.

## Webhook request forms

**Behavior**:

- `Webhook.Get({id})` is a `GET`.
- `Webhook.Delete({id})` needs a JSON request body, such as `{}`; a `POST` sent as `application/x-www-form-urlencoded` returns error -1004.
- An unquoted `id` in the `select` of `Webhook.Add` fails with error -1002.

**Observed on**: FileMaker Server 26.1.1.

## `cast()` is required in collection queries

**Behavior**: the path form `Field/Edm.Type` fails in a collection `$select` or `$filter` (error 8309). It works when reading one property of one record, `GET {table}({key})/{field}/Edm.String`.

- `$filter=cast(Field,Edm.String) eq '0'` works.
- `$select=cast(Field,Edm.String)` fails (error -1002). Use `$compute=cast(Field,Edm.String) as alias`.
- Field names containing spaces must be double-quoted inside `cast()`.

**Observed on**: FileMaker Server 26.1.1.

## `$compute` is accepted although not documented

**Documented behavior**: the Claris guide does not list `$compute` among supported features, nor among unsupported ones. Earlier revisions of this specification marked it as not supported.

**Observed behavior**: FMS 26.1.1 evaluated `cast()`, `add`, `toupper()`, `concat()` and `length()` in `$compute`, including two assignments in one request. When `$select` is omitted, the response holds only the computed aliases.

The minimum server version is unknown, so the per-version `$compute` flags in the capability manifest and language packages are unchanged. Treat support as version-specific observed behavior.

**Observed on**: FileMaker Server 26.1.1.

