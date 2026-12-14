<?php
// file generated with AI assistance: Claude Code - 2026-12-14 22:38:00 UTC

declare(strict_types=1);

namespace Dmstr\SymfonyJobQueue\Tests\Functional\App;

use Dmstr\SymfonyJobQueue\Entity\Job;
use Dmstr\SymfonyJobQueue\Service\Job\JobProcessorInterface;

/**
 * Processor of the test application, registered with autoconfiguration and
 * without an explicit tag, the way an application registers its processors.
 */
final class EchoJobProcessor implements JobProcessorInterface
{
    public const TYPE = 'test_echo';

    public function supports(string $jobType): bool
    {
        return self::TYPE === $jobType;
    }

    public function process(Job $job): void
    {
        $job->setResultData(['echo' => $job->getInputData()]);
    }
}
