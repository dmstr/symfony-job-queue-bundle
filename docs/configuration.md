<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Configuration

[Documentation index](README.md) · [Package README](../README.md)

The bundle has no configuration tree and reads no environment variables. It does not map its entity on its own, so the application adds three blocks to its configuration.

## Doctrine mapping

```yaml
doctrine:
    orm:
        mappings:
            DmstrSymfonyJobQueue:
                type: attribute
                is_bundle: false
                dir: '%kernel.project_dir%/vendor/dmstr/symfony-job-queue-bundle/src/Entity'
                prefix: 'Dmstr\SymfonyJobQueue\Entity'
```

The mapping name is free; the entity is `Dmstr\SymfonyJobQueue\Entity\Job` on the table `dmstr_job`.

## API Platform mapping

```yaml
api_platform:
    mapping:
        paths:
            - '%kernel.project_dir%/vendor/dmstr/symfony-job-queue-bundle/src/Entity'
```

Without this path API Platform does not discover the `Job` resource and the prune operation, see [resources.md](resources.md).

## Messenger routing

```yaml
framework:
    messenger:
        failure_transport: failed
        transports:
            async: '%env(MESSENGER_TRANSPORT_DSN)%'
            failed: 'doctrine://default?queue_name=failed'
        routing:
            'Dmstr\SymfonyJobQueue\Message\JobMessage': async
            'Dmstr\SymfonyJobQueue\Message\PruneJobs': async
```

Transport names and the DSN belong to the application. `JobQueueService` dispatches `JobMessage` through the default bus (`MessageBusInterface`). A message without a routing entry is handled synchronously: the job then runs inside the request that created it, and a failing job turns that request into an error. The retry strategy of the transport decides how often a failed job is retried, see [processors.md](processors.md#failures-and-retries).

## Migrations

If DoctrineMigrationsBundle is registered, the bundle prepends `doctrine_migrations.migrations_paths` with the namespace `Dmstr\SymfonyJobQueue\Migrations` and its `migrations/` directory, so `doctrine:migrations:migrate` creates the table `dmstr_job`. Without DoctrineMigrationsBundle nothing is prepended and the application creates the schema itself.

The migrations are portable across MySQL 8, PostgreSQL and SQLite. They create the table, then rename it twice (`job`, `za7_job`, `dmstr_job`) for applications that installed older releases. The indexes are `dmstr_job_type_idx`, `dmstr_job_status_idx`, `dmstr_job_created_at_idx` and `dmstr_job_type_status_idx`.

## Services

| Service id | Purpose |
|---|---|
| `Dmstr\SymfonyJobQueue\Service\JobQueueService` | public; validates, stores and dispatches a job |
| `Dmstr\SymfonyJobQueue\Service\Job\JobProcessorRegistry` | public; collects the services tagged `dmstr.job_queue.processor` |
| `Dmstr\SymfonyJobQueue\MessageHandler\JobMessageHandler` | runs a job, see [processors.md](processors.md) |
| `Dmstr\SymfonyJobQueue\Service\JobPruner` | deletes finished jobs, see [pruning.md](pruning.md) |
| `Dmstr\SymfonyJobQueue\State\JobPruneProcessor` | state processor of `POST /admin/jobs/prune` |
| `Dmstr\SymfonyJobQueue\Command\PruneJobsCommand` | `app:jobs:prune` |
| `Dmstr\SymfonyJobQueue\MessageHandler\PruneJobsHandler` | handles `PruneJobs` |
| `Dmstr\SymfonyJobQueue\Security\JobPermissions` | carries the permission tags, see [permissions.md](permissions.md) |
| `dmstr_job_queue.input_schema_resolver` | input-schema resolver for the schemas next to the entity, priority 10, see [input-validation.md](input-validation.md) |

The bundle autoconfigures `JobProcessorInterface` with the tag `dmstr.job_queue.processor`. The container parameter `dmstr_job_queue.dir` holds the bundle's root directory.

See also: [processors.md](processors.md), [resources.md](resources.md), [permissions.md](permissions.md)
