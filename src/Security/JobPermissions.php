<?php
// file generated with AI assistance: Claude Code - 2026-10-28 23:13:45 UTC

declare(strict_types=1);

namespace Dmstr\SymfonyJobQueue\Security;

/**
 * Carries the container tag "za7_core.permission" for the permissions this
 * bundle checks; the voter that decides them belongs to the application.
 *
 * "job:read" is used twice, in two separate worlds that merely share the
 * string: as permission here, and as serializer normalization group of the
 * Job resource.
 */
final class JobPermissions
{
    public const string READ = 'job:read';

    /** Delete finished jobs (POST /admin/jobs/prune, app:jobs:prune) */
    public const string PRUNE = 'job:prune';
}
