<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Resources

[Documentation index](README.md) · [Package README](../README.md)

`Job` lives under the route prefix `/admin` and appears under the OpenAPI tag `System`. With API Platform's usual `/api` prefix the routes are `/api/admin/...`. Jobs are created through `JobQueueService`, never through the API; the API reads them and deletes finished ones through the prune operation.

## Job

| | |
|---|---|
| Routes | `GET /admin/jobs`, `GET /admin/jobs/{id}`, `POST /admin/jobs/prune` |
| Table | `dmstr_job` |
| Permission | `job:read` (reads), `job:prune` (prune) |
| Pagination | 30 items per page |

| Field | Column | Type |
|---|---|---|
| `id` | `id` | UUID v4 as string, set on creation |
| `type` | `type` | string, at most 50 characters, selects the processor |
| `status` | `status` | `pending`, `running`, `completed` or `failed` |
| `inputData` | `input_data` | JSON object, the validated input |
| `resultData` | `result_data` | JSON, nullable, set by the processor |
| `errorMessage` | `error_message` | text, nullable, message of the last failure |
| `progress` | `progress` | integer, 0 to 100 by convention, 100 when completed |
| `startedAt` | `started_at` | datetime, nullable |
| `completedAt` | `completed_at` | datetime, nullable, set on `completed` and `failed` |
| `createdAt` | `created_at` | datetime |
| `updatedAt` | `updated_at` | datetime, changes on every write |

Filters:

- `type`, `status`: exact match, e.g. `?status=failed`
- `errorMessage`: partial match
- `startedAt`, `completedAt`, `createdAt`, `updatedAt`: date ranges, e.g. `?createdAt[after]=2026-12-01`
- `order[...]` on `type`, `status`, `progress`, `startedAt`, `completedAt`, `createdAt`, `updatedAt`, e.g. `?order[createdAt]=desc`; `order[id]` is not offered and is ignored

Polling one job:

```bash
curl -H "Authorization: Bearer $TOKEN" -H "Accept: application/json" \
  "https://example.com/api/admin/jobs/$JOB_ID"
```

The prune operation is described in [pruning.md](pruning.md).

## Two meanings of `job:read`

`job:read` is both the permission of the read operations and the Serializer normalization group of the resource. As a voter attribute it decides whether a user may call the endpoint; as a serializer group it selects the properties in the response. Granting the permission does not change the serialized fields, and the group grants no access.

See also: [permissions.md](permissions.md), [processors.md](processors.md#lifecycle)
