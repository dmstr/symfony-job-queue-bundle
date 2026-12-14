<?php
// file generated with AI assistance: Claude Code - 2026-06-10 11:30:00 UTC

declare(strict_types=1);

namespace Dmstr\SymfonyJobQueue;

use Dmstr\SymfonyJobQueue\Service\Job\JobProcessorInterface;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class SymfonyJobQueueBundle extends AbstractBundle
{
    protected string $extensionAlias = 'dmstr_symfony_job_queue';

    public function loadExtension(
        array $config,
        ContainerConfigurator $container,
        ContainerBuilder $builder,
    ): void {
        // Root of the bundle, for the input schemas next to its entities
        $builder->setParameter('dmstr_job_queue.dir', \dirname(__DIR__));
        $container->import(__DIR__ . '/../config/services.yaml');

        // Every autoconfigured processor reaches JobProcessorRegistry without
        // an explicit tag in the application
        $builder->registerForAutoconfiguration(JobProcessorInterface::class)
            ->addTag('dmstr.job_queue.processor');
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        // Empty configuration tree for now — bundle is config-less.
    }

    public function prependExtension(
        ContainerConfigurator $container,
        ContainerBuilder $builder,
    ): void {
        // ContainerConfigurator::extension() throws while prepending if the
        // extension is not registered, so skip without DoctrineMigrationsBundle.
        if (!$builder->hasExtension('doctrine_migrations')) {
            return;
        }

        $container->extension('doctrine_migrations', [
            'migrations_paths' => [
                'Dmstr\\SymfonyJobQueue\\Migrations' => __DIR__ . '/../migrations',
            ],
        ]);
    }
}
