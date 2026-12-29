# 03 — Query Options

FileMaker OData supports a subset of OData 4.0 system query options. This document details each supported option, its syntax, and FileMaker-specific notes.

## Supported query options

| Option | Supported | Notes |
|--------|-----------|-------|
| `$filter` | Yes | Operator/function subset (see [docs/01-conformance.md](01-conformance.md)) |
| `$select` | Yes | |
| `$orderby` | Yes | Field names only; no built-in functions |
| `$top` | Yes | |
| `$skip` | Yes | |
| `$expand` | Yes | Navigation properties |
| `$count` | Yes | Inline `?$count=true` only; `/$count` suffix not supported |
| `$apply` | Yes | Claris 2024+ (FMS 22.0.1+) |
| `$search` | No | Explicitly unsupported |
| `$compute` | Undocumented | Accepted by FMS 26.1.1; see [13-quirks.md](13-quirks.md) |
| `$format` | Limited | Overridden by `Accept` header |

## `$filter`

Filters records by evaluating an expression for each record.

### Syntax

```
GET /<database>/<table>?$filter=<expression>
```

### Example

```
/fmi/odata/v4/ContactMgmt/Contacts?$filter=Title eq 'Manager' or startswith(Title,'Admin')
```

### FileMaker-specific notes

- Date, time, and timestamp formats conform to ISO 8601. Time zone offsets are relative to the server's time zone.
- Field names with special characters (spaces, underscores) must be enclosed in double-quotation marks: `"First Name" eq 'John'`.
- Field names can be replaced with FileMaker Field IDs (FMFID) for stability across renames (Claris 2026+).
- See [docs/01-conformance.md](01-conformance.md) for the full list of supported operators and functions.

## `$select`

Limits the fields returned for each record.

### Syntax

```
GET /<database>/<table>?$select=<field1>,<field2>,...
```

### Example

```
/fmi/odata/v4/ContactMgmt/Contacts?$select=Company,Website
```

### Default behavior

By default, all fields are returned **except** container and summary fields.

### FileMaker-specific notes

- The `ROWID` and `ROWMODID` system fields are included by specifying them in `$select`: `$select=ROWID, ROWMODID`.
  - `ROWID` = `Get(RecordID)` for the record.
  - `ROWMODID` = `Get(RecordModificationCount)` for the record.
- `$select` queries can be nested within other `$select` queries and within other query options:
  ```
  GET /Categories?$expand=Products&$select=Name,Products/Name
  ```

## `$orderby`

Sorts records in ascending (default) or descending order.

### Syntax

```
GET /<database>/<table>?$orderby=<field> {asc|desc}
```

### Example

```
/fmi/odata/v4/ContactMgmt/Contacts?$orderby=Company desc
```

### FileMaker-specific notes

- Field names with special characters must be enclosed in double-quotation marks.
- The `$orderby` option does **not** support OData built-in functions — only field names.
- The `<field>` segment can be the field name or the FileMaker Field ID (FMFID).

## `$top` and `$skip`

Paginates through a result set.

### Syntax

```
GET /<database>/<table>?$top=<number>
GET /<database>/<table>?$skip=<number>
GET /<database>/<table>?$top=<number>&$skip=<number>
```

### Examples

```
/fmi/odata/v4/ContactMgmt/Contacts?$top=2        # First 2 records
/fmi/odata/v4/ContactMgmt/Contacts?$skip=19       # Records starting from 20th
/fmi/odata/v4/ContactMgmt/Contacts?$top=10&$skip=20  # Records 21-30
```

## `$expand`

Includes related records along with the primary records in the response.

### Syntax

```
GET /<database>/<table>?$expand=<related-table>
```

### Example

```
/fmi/odata/v4/ContactMgmt/Contacts?$expand=Orders
```

### Nested expansion and expand counts (FMS 26.1.1+)

FileMaker Server 26.1.1 adds nested `$expand` operations and `$count=true` inside an expand clause. Options inside an expand clause are separated with semicolons:

```
# Include a count of related orders
GET /Customer?$expand=Purchase($count=true)

# Expand one level further and count at both levels
GET /Customer?$expand=Purchase($expand="Product"($count=true);$count=true)

# Filter and sort expanded records
GET /Contacts?$expand=Orders($orderby=PurchaseDate;$filter=Quantity gt 5)
```

Within an `$expand` clause, FileMaker documents support for `$select`, `$apply`, `$filter`, `$orderby`, nested `$expand`, and `$count=true` on FMS 26.1.1+.

Expanded record counts are returned as separate properties named `<navigation>@count`, alongside the expanded navigation property. They are not returned as `@odata.count` inside the expanded array.

Older servers support only single-level expansion and do not support `$count=true` in this position.

### Nested field selection

`$expand` can be combined with `$select` for nested field selection:

```
GET /Categories?$expand=Products&$select=Name,Products/Name
```

## `$count`

Requests a count of matching records alongside the records.

### Syntax

```
GET /<database>/<table>?$count=true
```

### Example

```
/fmi/odata/v4/ContactMgmt/Contacts?$count=true
```

### FileMaker-specific notes

- `$count` ignores `$top` and `$skip` — it returns the total count across all matching records, including those matching `$filter` if specified.
- The `/$count` suffix form (e.g. `/<table>/$count`) is **not supported**. Always use the inline `?$count=true` form.
- To get only the count without records, combine with `$top=0`: `?$count=true&$top=0`.

## `$apply`

Transforms returned records using filtering, aggregation, grouping, sorting, and limiting transformations.

### Syntax

```
GET /<database>/<table>?$apply=<transformation>
```

### Supported transformations

| Transformation | Description | Minimum version |
| -------------- | ----------- | --------------- |
| `aggregate(<field> with <function> as <alias>)` | Aggregate a field | FMS 22.0 |
| `aggregate(<field> add <value> with <function> as <alias>)` | Aggregate with offset | FMS 22.0 |
| `groupby(("<field1>", "<field2>"))` | Group by fields | FMS 22.0 |
| `groupby(("<field>"), aggregate(...))` | Group by with aggregation | FMS 22.0 |
| `aggregate($count as <alias>)` | Count input records or records per group | FMS 26.1.1 |
| `filter(<expression>)` | Filter input records or grouped results in a chain | FMS 26.1.1 |
| `orderby(<field> [asc or desc])` | Sort input records or grouped results in a chain | FMS 26.1.1 |
| `top(<number>)` | Limit input records or grouped results in a chain | FMS 26.1.1 |

### Aggregate functions

| Function | Description |
| -------- | ----------- |
| `sum` | Sum of values |
| `min` | Minimum value |
| `max` | Maximum value |
| `average` | Average of values |
| `countdistinct` | Count of distinct values |
| `$count` | Count records; used as `aggregate($count as Alias)`, not as `<field> with count` |

### Examples

```
# Aggregate with sum and average
/fmi/odata/v4/Inventory/Purchase?$apply=aggregate(Total add 1 with sum as t, Total with average as a)

# Count all records (FMS 26.1.1+)
/fmi/odata/v4/Inventory/Purchase?$apply=aggregate($count as RecordCount)

# Count records per group (FMS 26.1.1+)
/fmi/odata/v4/Inventory/Purchase?$apply=groupby(("Product ID"),aggregate($count as RecordCount))

# Chain filter, group, aggregate, and post-filter (FMS 26.1.1+)
/fmi/odata/v4/Inventory/Purchase?$apply=filter(Total gt 100)/groupby(("Product ID"),aggregate(Total with sum as ProductTotal))/filter(ProductTotal lt 200)
```

### Transformation chaining (FMS 26.1.1+)

The official FileMaker documentation states that `$apply` supports chaining **up to three transformation operations**, separated by `/`. Operations are evaluated in sequence.

Supported chain positions include:

- `filter()` before aggregation to restrict input records, or after aggregation to filter grouped/aggregated results by alias.
- `orderby()` before aggregation to sort input records, or after aggregation to sort grouped/aggregated results by alias.
- `top()` before or after aggregation. Use it with `orderby()` before aggregation to avoid non-deterministic results.
- `orderby()` and `top()` before aggregation are not supported with `$crossjoin`.

Live validation note: one FMS 26.1.1 server accepted chains containing four and five transformations even though the documented maximum is three. Treat three as the portable documented limit; see [docs/13-quirks.md](13-quirks.md).

Aggregate count responses may include a type annotation key named `<alias>@type` next to the `<alias>` value.

### Version requirement

Base `$apply` aggregation/grouping is supported in **Claris 2025+ (FileMaker Server 22.0+)**. `$count` aggregation and chained transformations require **FileMaker Server 26.1.1+**.

## Updating multiple records with PATCH

FileMaker supports collection-level PATCH requests using `$filter` criteria:

```
PATCH /fmi/odata/v4/<database>/<table>?$filter=<expression>
Content-Type: application/json

{
  "Website": "www.example.com"
}
```

This is distinct from single-record PATCH on `/<table>(<key>)`. The exact introduction version of collection PATCH is not established in the currently indexed documentation, but it predates FMS 26.1.1.

FMS 26.1.1 adds handling for `Prefer` maxpagesize on PATCH. Both of these request spellings were accepted in live validation:

```
Prefer: maxpagesize=1
Prefer: odata.maxpagesize=1
```

Successful responses normalized the applied preference to:

```
Preference-Applied: odata.maxpagesize=1
```

Important live behavior: in validation against FMS 26.1.1, the response contained at most the requested page size, but **all records matching the `$filter` were still updated**. Do not rely on maxpagesize as a write-safety limit. Treat it as response paging/representation behavior unless Claris documents or a future server release demonstrates otherwise.

## Combining query options

Multiple query options can be combined in a single request using `&`:

```
GET /<database>/<table>?$filter=<expr>&$select=<fields>&$orderby=<field> desc&$top=10&$skip=20&$count=true
```

## URL encoding notes

- Commas in `$select`, `$orderby`, and `$expand` must **not** be percent-encoded (FileMaker rejects `%2C`).
- Dollar signs in system query options must **not** be percent-encoded (FileMaker rejects `%24`).
- Parentheses in `$apply` expressions must **not** be percent-encoded (FileMaker rejects `%28`/`%29`). The `aggregate(...)` and `groupby((...))` syntax requires literal parentheses.
- Single quotes in string literals must be doubled: `'O''Brien'`.
- Spaces should be encoded as `%20`, not `+`.
- See [docs/13-quirks.md](13-quirks.md) for full encoding details.
