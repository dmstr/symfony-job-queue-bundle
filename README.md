<!-- file generated with AI assistance: Claude Code - 2026-10-28 23:10:00 UTC -->

# dmstr/symfony-job-queue-bundle

[![Packagist](https://img.shields.io/packagist/v/dmstr/symfony-job-queue-bundle)](https://packagist.org/packages/dmstr/symfony-job-queue-bundle) [![Tests](https://github.com/dmstr/symfony-job-queue-bundle/actions/workflows/tests.yml/badge.svg)](https://github.com/dmstr/symfony-job-queue-bundle/actions/workflows/tests.yml) [![License](https://img.shields.io/packagist/l/dmstr/symfony-job-queue-bundle)](LICENSE)

Persisted background jobs on top of Symfony Messenger. Every job is a row in `dmstr_job` with status, input, progress and result. Its input is validated against a JSON Schema before it is stored, a processor of the application runs it in a Messenger worker, and clients poll it through a read-only API Platform resource. Finished jobs are pruned via REST, CLI or a scheduler message.

## Installation

Requirements: PHP >= 8.5, Symfony 7 with Messenger, SecurityBundle and ExpressionLanguage, API Platform 4, Doctrine ORM 3 with DoctrineBundle, [dmstr/openapi-json-schema-bundle](https://github.com/dmstr/openapi-json-schema-bundle) ^0.5 or ^0.6. DoctrineMigrationsBundle is optional and creates the table.

```bash
composer require dmstr/symfony-job-queue-bundle
```

Symfony Flex registers the bundle. Without Flex, add it and dmstr/openapi-json-schema-bundle to `config/bundles.php`:

```php
Dmstr\OpenApiJsonSchema\OpenApiJsonSchemaBundle::class => ['all' => true],
Dmstr\SymfonyJobQueue\SymfonyJobQueueBundle::class => ['all' => true],
```

With DoctrineMigrationsBundle registered, `bin/console doctrine:migrations:migrate` creates the table `dmstr_job`.

## Configuration

The bundle has no configuration tree. The application maps the entity for Doctrine and API Platform and routes the job messages to an asynchronous transport:

```yaml
doctrine:
    orm:
        mappings:
            DmstrSymfonyJobQueue:
                type: attribute
                is_bundle: false
                dir: '%kernel.project_dir%/vendor/dmstr/symfony-job-queue-bundle/src/Entity'
                prefix: 'Dmstr\SymfonyJobQueue\Entity'

api_platform:
    mapping:
        paths:
            - '%kernel.project_dir%/vendor/dmstr/symfony-job-queue-bundle/src/Entity'

framework:
    messenger:
        routing:
            'Dmstr\SymfonyJobQueue\Message\JobMessage': async
            'Dmstr\SymfonyJobQueue\Message\PruneJobs': async
```

Without the routing, Messenger runs a job synchronously inside the request that created it. [docs/configuration.md](docs/configuration.md) explains each block, the prepended migrations path and the services.

Every operation checks one permission attribute:

| Permission | Grants |
|---|---|
| `job:read` | read jobs |
| `job:prune` | delete finished jobs |

The application needs a security voter that decides these attributes. Without one, every authenticated request gets 403, administrators included. [docs/permissions.md](docs/permissions.md) describes the voter contract and shows a minimal voter.

## Usage

A processor runs the jobs of one or more types. Every autoconfigured service that implements `JobProcessorInterface` is found:

```php
use Dmstr\SymfonyJobQueue\Entity\Job;
use Dmstr\SymfonyJobQueue\Service\Job\JobProcessorInterface;

final class ReportExportProcessor implements JobProcessorInterface
{
    public function supports(string $jobType): bool
    {
        return 'report_export' === $jobType;
    }

    public function process(Job $job): void
    {
        $year = $job->getInputData()['year'];
        // ... the actual work
        $job->setResultData(['file' => "reports/$year.csv"]);
    }
}
```

Create a job, for example in the state processor of an API operation, and poll it:

```php
// The third argument names the operation whose input schema validates the input
$job = $jobQueueService->createAndDispatch('report_export', ['year' => 2026], 'report_export');
```

```bash
curl -H "Authorization: Bearer $TOKEN" "https://example.com/api/admin/jobs/$JOB_ID"
```

| Entry point | Purpose |
|---|---|
| `JobQueueService::createAndDispatch()` | validate the input, store the job, dispatch `JobMessage` |
| `JobProcessorInterface` | run the jobs of a type |
| `GET /api/admin/jobs`, `GET /api/admin/jobs/{id}` | list and poll jobs |
| `POST /api/admin/jobs/prune` | delete finished jobs |
| `app:jobs:prune` | CLI mirror of the prune operation |
| `PruneJobs` message | prune from the application's scheduler |

## Features

- Job lifecycle `pending`, `running`, `completed`, `failed` with progress, result and error message ([docs/processors.md](docs/processors.md))
- Processors found by their interface, no tag needed ([docs/processors.md](docs/processors.md))
- A failing job is marked `failed` and the error re-thrown, so Messenger retries and the failure transport keep working ([docs/processors.md](docs/processors.md))
- Input validated against the operation's JSON Schema before the job is stored ([docs/input-validation.md](docs/input-validation.md))
- Jobs as a read-only admin resource with filters, ordering and 30 items per page ([docs/resources.md](docs/resources.md))
- Pruning of finished jobs via REST, CLI and scheduler message, in batches, with dry run ([docs/pruning.md](docs/pruning.md))
- Permission attributes instead of roles, declared at a container tag ([docs/permissions.md](docs/permissions.md))

## Documentation

Detailed documentation: [docs/README.md](docs/README.md). Changes per release: [CHANGELOG.md](CHANGELOG.md).

## License

MIT, see [LICENSE](LICENSE).
