# 01 — OData Standard Conformance

## Conformance level

FileMaker Server and FileMaker Cloud support OData at the **intermediate conformance level**, with some exceptions.

- **Claris FileMaker 2023 (v20.x)**: implements OData 4.0.
- **Claris FileMaker 2024 (v21.x) onward**: implements partial OData 4.01 at intermediate conformance level. OData 4.01 was designed by OASIS to allow partial adoption, and Claris selectively integrated high-utility features rather than rewriting for full compliance.

The URL version segment remains `v4` for all versions. The `OData-Version` response header may be used to distinguish 4.0 vs 4.01 behavior.

### OData 4.01 features adopted in v21.1+

| Feature | Description |
| ------- | ----------- |
| Simplified Query Syntax | System query options no longer require `$` prefix (e.g., `select` instead of `$select`) |
| Argument Parameterization | Placeholders for data variables in `$filter` to avoid string concatenation |
| Advanced Query Nesting | Nesting within `$select`, `$expand`, and `$crossjoin` |
| Data Type Casting | On-the-fly type conversion in queries (e.g., `cast(Field,Edm.String)`; see [13-quirks.md](13-quirks.md)) |
| Batch Preference Inheritance | Headers set at batch request level cascade to individual operations |

### Key limitations of the partial 4.01 implementation

| Limitation | Description |
| ------- | ----------- |
| `@odata.count` vs `@count` toggle | In full OData 4.01, `@odata.count` was replaced by `@count`. FileMaker lets you pass version headers to toggle between 4.0 and 4.01 behavior to avoid breaking legacy integrations. |
| No layout engine | Unlike the Data API, OData bypasses the layout schema layer entirely, interacting directly with base Table Occurrences on the relationship graph. |
| Missing function evaluations in `$select` | Broad function evaluations in `$select` are not supported, preventing OData from fully replacing ODBC for some use cases. |
| Parameterization is `$filter`-only | Cannot parameterize field names in `$select` or aggregation arguments in `$apply`. |

## Supported OData features

These standard OData features are supported by the FileMaker OData API:

| Feature | Status | Notes |
| ------- | ------ | ----- |
| Service document | Supported | GET on the database root returns the service document |
| Metadata (`$metadata`) | Supported | CSDL/EDMX XML format with FileMaker annotations |
| Request records from a table | Supported | GET on `/<database>/<table>` |
| Request individual record | Supported | GET on `/<database>/<table>(<key>)` |
| Request individual field value | Supported | GET on `/<database>/<table>(<key>)/<field>` |
| Request binary field value | Supported | GET on `/<database>/<table>(<key>)/<field>/$value` |
| Navigate related tables | Supported | Via navigation properties and `$expand` |
| Cross join of unrelated tables | Supported | Via `$expand` with cross-join syntax |
| Create a record | Supported | POST on `/<database>/<table>` |
| Update a record | Supported | PATCH or PUT on `/<database>/<table>(<key>)` |
| Delete a record | Supported | DELETE on `/<database>/<table>(<key>)` |
| Update record references (`$ref`) | Supported | POST/PATCH/PUT/DELETE on `.../<related>/$ref` |
| Batch requests (`$batch`) | Supported | POST on `/<database>/$batch` with `multipart/mixed` |
| Query option `$filter` | Supported | With operator/function subset (see below) |
| Query option `$select` | Supported | |
| Query option `$orderby` | Supported | No built-in functions allowed |
| Query option `$top` | Supported | |
| Query option `$skip` | Supported | |
| Query option `$expand` | Supported | Nested `$expand` and `$count=true` in expand require FMS 26.1.1+ |
| Query option `$count` | Supported | Inline form `?$count=true` only (not `/$count` suffix) |
| Query option `$apply` | Supported | aggregate/groupby (FMS 22.0+); `$count` aggregate and chained transformations require FMS 26.1.1+ |
| JSON format | Supported | `application/json` (default) |
| Atom/XML format | Supported | `application/atom+xml` or `application/xml` |
| `IEEE754Compatible=true` | Supported | Edm.Int64 and Edm.Decimal returned as strings |
| `Prefer: odata.continue-on-error` | Supported | |
| `Prefer: odata.maxpagesize` | Supported | |
| `Prefer: return=representation` | Supported | |
| `Prefer: return=minimal` | Supported | |
| Modify schema (create/delete tables, fields, indexes) | Supported | Via system tables (see [docs/10-schema-modification.md](10-schema-modification.md)) |
| Run scripts | Supported (non-standard) | FileMaker-specific action (see [docs/06-scripts.md](06-scripts.md)) |
| Container data upload/download | Supported (non-standard) | FileMaker-specific (see [docs/07-containers.md](07-containers.md)) |
| Webhooks | Supported (non-standard) | FileMaker-specific (see [docs/09-webhooks.md](09-webhooks.md)) |


## Exact point-release capability gates

The major-version matrix is not sufficient for capabilities introduced in FileMaker Server point releases. In particular, the following OData capabilities require **FileMaker Server 26.1.1 or later**, even though their major version is still 26.x:

| Capability | Kind | Minimum version |
| ---------- | ---- | --------------- |
| `aggregate($count as Alias)` in `$apply` | New capability | 26.1.1 |
| `$apply` transformation chaining (`filter()`, `groupby()`, `aggregate()`, `top()`, `orderby()`) | New capability | 26.1.1 |
| Nested `$expand` operations | New capability | 26.1.1 |
| `$count=true` inside `$expand` | New capability | 26.1.1 |
| Custom field display names for input and output | New capability | 26.1.1 |
| `Webhook.DeleteAll` | New capability | 26.1.1 |
| `Webhook.GetAll`/`Webhook.DeleteAll` on closed databases with creator credentials | New capability | 26.1.1 |
| `Webhook.Invoke(id)` clearing `failedAttempts` | Behavior change | 26.1.1 |
| PATCH `Prefer` maxpagesize handling | Behavior change | 26.1.1 |
| Correct group counts for `$apply=groupby` with count enabled | Behavior fix | 26.1.1 |
| `$orderby` in `$crossjoin` | Behavior fix | 26.1.1 |
| POST responses omitting summary field contents | Behavior fix | 26.1.1 |
| POST decimal precision preservation | Behavior fix | 26.1.1 |
| `$apply` no longer silently ignored in `$crossjoin` | Behavior fix | 26.1.1 |
| Concurrent same-table query performance | Performance fix | 26.1.1 |

Consumers that gate features only on major version `26` may incorrectly enable these capabilities on 26.0.x. Use the exact-release registry in `schema/fms-odata-capabilities.json` or the spec package helpers.

## Unsupported OData features

These OData features from the intermediate conformance level are **not supported**:

| Feature | Status | Notes |
| ------- | ------ | ----- |
| `$search` query option | Not supported | |
| Lambda operators `any` and `all` | Not supported | |
| `fractionalseconds()` function | Not supported | |
| `isof()` function | Not supported | |
| `geo.distance()` function | Not supported | |
| `geo.length()` function | Not supported | |
| `geo.intersects()` function | Not supported | |
| `$orderby` with built-in functions | Not supported | Only field names, not functions |
| `/$count` suffix form | Not supported | Use inline `?$count=true` instead |
| `$compute` query option | Undocumented | Accepted by FMS 26.1.1; see [13-quirks.md](13-quirks.md) |
| Delta query (`$delta`) | Not supported | |
| Asynchronous requests | Not supported | |
| `$format` query option | Limited | Overridden by `Accept` header; not fully documented |

## `$filter` operator and function support

### Supported operators

| Operator | Description |
| ---------- | ----------- |
| `eq` | Equal |
| `ne` | Not equal |
| `gt` | Greater than |
| `ge` | Greater than or equal |
| `lt` | Less than |
| `le` | Less than or equal |
| `and` | Logical AND |
| `or` | Logical OR |
| `not` | Logical NOT |
| `()` | Grouping |

### Supported built-in functions

| Function | Notes |
| ---------- | ----- |
| `startswith()` | |
| `endswith()` | |
| `contains()` | |
| `length()` | |
| `tolower()` | |
| `toupper()` | |
| `trim()` | |
| `substring()` | |
| `indexof()` | |
| `concat()` | |
| `year()` | Date/time |
| `month()` | Date/time |
| `day()` | Date/time |
| `hour()` | Date/time |
| `minute()` | Date/time |
| `second()` | Date/time |
| `date()` | Date/time |
| `time()` | Date/time |
| `round()` | Numeric |
| `floor()` | Numeric |
| `ceiling()` | Numeric |

### Unsupported built-in functions

| Function | Notes |
| ---------- | ----- |
| `fractionalseconds()` | Explicitly unsupported |
| `isof()` | Explicitly unsupported |
| `geo.distance()` | Explicitly unsupported |
| `geo.length()` | Explicitly unsupported |
| `geo.intersects()` | Explicitly unsupported |
| `any` / `all` (lambda) | Explicitly unsupported |

## FileMaker features not accessible via standard OData calls

These FileMaker features are **not directly accessible** through standard OData API calls, but may be available indirectly via scripts:

| Feature | Workaround |
| --------- | ---------- |
| Access to data in external ODBC data sources | Use scripts |
| Calculation fields depending on FileMaker plug-ins | Use scripts |
| Calculation fields depending on host file system info (e.g. `Get(TemporaryPath)`) | Use scripts |
| Calculation fields depending on plug-in info or script triggers | Use scripts |
| Script trigger activation | Not supported (scripts run server-side, triggers do not fire) |

Scripts run by OData API calls are **server-side scripts** — they behave the same as those run by the Perform Script on Server script step, running in separate processes from standard OData API calls.

## Data format support

| Format | Request | Response | Notes |
| -------- | --------- | ---------- | ----- |
| JSON | `application/json` | `application/json` (default) | Default format |
| Atom/XML | `application/atom+xml` or `application/xml` | `application/atom+xml` or `application/xml` | For XML-structured data |
| HTML | — | `text/html` | Response only |
| Multipart | `multipart/mixed` | `multipart/mixed` | For `$batch` operations |
| Binary | (container-specific Content-Type) | (container-specific) | For container field binary updates |

## HTTP method support

| Method | Used for |
| ------ | ------- |
| `GET` | Metadata, query, request data |
| `POST` | Create record, create table, create field index, run script, update record references, create webhook |
| `PATCH` | Update record, update record references, update container (binary), add fields to table |
| `PUT` | Create record (alternative), update record, update record references, update container, add fields to table |
| `DELETE` | Delete record, delete table, delete field, delete index, update record references (detach) |
