<?php
// file generated with AI assistance: Claude Code - 2026-12-14 22:38:00 UTC

declare(strict_types=1);

namespace Dmstr\SymfonyJobQueue\Tests\Functional;

use Dmstr\SymfonyJobQueue\Entity\Job;
use Dmstr\SymfonyJobQueue\Service\Job\JobProcessorRegistry;
use Dmstr\SymfonyJobQueue\Service\JobQueueService;
use Dmstr\SymfonyJobQueue\Tests\Functional\App\EchoJobProcessor;
use Dmstr\SymfonyJobQueue\Tests\Functional\App\TestKernel;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * An autoconfigured service that implements JobProcessorInterface reaches
 * the registry without an explicit tag.
 */
final class JobProcessorAutoconfigurationTest extends KernelTestCase
{
    public function testRegistryFindsAnAutoconfiguredProcessor(): void
    {
        $registry = static::getContainer()->get(JobProcessorRegistry::class);

        self::assertInstanceOf(EchoJobProcessor::class, $registry->getProcessor(EchoJobProcessor::TYPE));
    }

    public function testDispatchedJobIsProcessedByTheAutoconfiguredProcessor(): void
    {
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $schemaTool = new SchemaTool($em);
        $schemaTool->dropSchema($em->getMetadataFactory()->getAllMetadata());
        $schemaTool->createSchema($em->getMetadataFactory()->getAllMetadata());

        // The test bus has no transport, so the job is handled synchronously
        $job = static::getContainer()->get(JobQueueService::class)
            ->createAndDispatch(EchoJobProcessor::TYPE, ['text' => 'hello']);

        $em->clear();
        $reloaded = $em->find(Job::class, $job->getId());
        self::assertNotNull($reloaded);
        self::assertSame('completed', $reloaded->getStatus());
        self::assertSame(100, $reloaded->getProgress());
        self::assertSame(['echo' => ['text' => 'hello']], $reloaded->getResultData());
    }

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }
}
