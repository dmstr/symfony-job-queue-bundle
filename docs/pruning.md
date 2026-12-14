<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Pruning finished jobs

[Documentation index](README.md) · [Package README](../README.md)

Every job stays in `dmstr_job` with its input and result after it has finished. The bundle deletes the `completed` and `failed` jobs that were created more than `days` days ago; `pending` and `running` jobs are never deleted, whatever their age.

## Entry points

All three share the service `JobPruner`.

### REST

`POST /api/admin/jobs/prune`, operation name `job_prune`, permission `job:prune`.

```bash
curl -X POST -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" \
  -d '{"days": 30, "dryRun": true}' \
  https://example.com/api/admin/jobs/prune
```

Response, status 200, with these properties (in the default JSON-LD format next to `@context`, `@id` and `@type`):

```json
{"days": 30, "before": "2026-11-14T22:40:38+00:00", "deleted": 412, "dryRun": true}
```

`before` is the cut-off: finished jobs created before it are deleted. In a dry run `deleted` is the number that would be deleted.

### CLI

```bash
bin/console app:jobs:prune [--days=30] [--dry-run]
```

The options are validated against the same schema as the REST body; invalid input exits with code 2.

### Scheduler

The message `Dmstr\SymfonyJobQueue\Message\PruneJobs` runs a prune, never as a dry run. Its handler logs the result at level `info`. In a Symfony Scheduler schedule:

```php
use Dmstr\SymfonyJobQueue\Message\PruneJobs;
use Symfony\Component\Scheduler\RecurringMessage;

RecurringMessage::every('1 day', new PruneJobs(days: 30));
```

## Input schema

The schema is `src/Entity/Job/prune.input.json`. dmstr/openapi-json-schema-bundle validates REST and CLI input against it and publishes it as the OpenAPI request body; the bundle registers its own input-schema resolver (`dmstr_job_queue.input_schema_resolver`) for it.

| Property | Type | Default | Rule |
|---|---|---|---|
| `days` | integer | 30 | at least 1 |
| `dryRun` | boolean | `false` | |

Unknown properties are rejected.

## Behaviour

- The age is taken from `created_at`, the indexed column, not from `completed_at`.
- Deletes in batches of 1000 ids until no matching row is left, so a large table is not locked by one statement.
- A dry run runs one `COUNT(*)` and deletes nothing.
- On MySQL the first run on a large table writes every deleted row, JSON payload included, to the binary log. Check the free disk space and start with a dry run. InnoDB keeps the freed space in the table file; `OPTIMIZE TABLE dmstr_job` returns it to the file system afterwards.

## Custom action marker

The operation carries `extraProperties: ['custom_action' => true]`. Consumers that classify custom actions by this key, such as [dmstr/api-platform-utils-bundle](https://github.com/dmstr/api-platform-utils-bundle) 0.8 and later, list it as an action (`schema:Action`) in the Hydra documentation, so an admin UI shows it in its actions menu. Other consumers ignore the key.

See also: [resources.md](resources.md), [permissions.md](permissions.md)
