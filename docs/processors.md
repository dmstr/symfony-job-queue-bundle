<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Processors

[Documentation index](README.md) · [Package README](../README.md)

A processor does the work of a job. The bundle stores the job, runs it and records the outcome; what a job type means is up to the application.

## Writing a processor

```php
<?php

declare(strict_types=1);

namespace App\Job;

use Dmstr\SymfonyJobQueue\Entity\Job;
use Dmstr\SymfonyJobQueue\Service\Job\JobProcessorInterface;
use Doctrine\ORM\EntityManagerInterface;

final class ReportExportProcessor implements JobProcessorInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function supports(string $jobType): bool
    {
        return 'report_export' === $jobType;
    }

    public function process(Job $job): void
    {
        $year = $job->getInputData()['year'];

        // ... first half of the work
        $job->setProgress(50);
        $this->entityManager->flush();

        // ... second half
        $job->setResultData(['file' => "reports/$year.csv"]);
    }
}
```

With autoconfiguration, the default in `config/services.yaml`, the bundle tags every service that implements `JobProcessorInterface` with `dmstr.job_queue.processor`. Without autoconfiguration, add the tag to the service yourself. `JobProcessorRegistry` asks the tagged processors in order and takes the first whose `supports()` returns true; the job type is a string of at most 50 characters.

## Lifecycle

```mermaid
stateDiagram-v2
    [*] --> pending: createAndDispatch()
    pending --> running: worker picks up JobMessage
    running --> completed: process() returns
    running --> failed: process() throws
    failed --> running: Messenger retry
```

| Step | What `JobMessageHandler` sets |
|---|---|
| `createAndDispatch()` | `status` `pending`, `type`, `inputData`; the job is flushed, then `JobMessage` with its id is dispatched |
| worker starts | `status` `running`, `startedAt`; flushed before the processor is called |
| `process()` returns | `status` `completed`, `completedAt`, `progress` 100 |
| `process()` throws | `status` `failed`, `completedAt`, `errorMessage` (the message of the throwable) |

The handler flushes once more after the processor, so what the processor sets on the job (`resultData`, `progress`) is stored with the final status. Intermediate progress is only visible to clients polling the [resource](resources.md) when the processor flushes itself, as in the example. `updatedAt` changes on every flush.

## Failures and retries

The handler catches every `\Throwable`, PHP errors such as `\TypeError` included, marks the job `failed` and re-throws it. Messenger then applies the retry strategy of the transport and finally moves the message to the failure transport. A retry runs the same job again: it goes back to `running` with a new `startedAt`. The `errorMessage` of an earlier attempt stays on the job when a retry completes.

Two cases fail the same way:

- No processor supports the job type: `\RuntimeException('No processor found for job type "<type>"')`, the job is marked `failed`.
- The job row no longer exists, for example because it was deleted: `\RuntimeException('Job with ID "<id>" not found')`, nothing is written.

To give up without a retry, throw `Symfony\Component\Messenger\Exception\UnrecoverableMessageHandlingException` from `process()`.

See also: [input-validation.md](input-validation.md), [resources.md](resources.md), [configuration.md](configuration.md#messenger-routing)
