<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Permissions

[Documentation index](README.md) · [Package README](../README.md)

Every operation checks a permission attribute with `is_granted()`, not a role. Which roles hold a permission is decided by the application, so the bundle ships no default.

| Permission | Constant on `Dmstr\SymfonyJobQueue\Security\JobPermissions` | Operations |
|---|---|---|
| `job:read` | `READ` | `GET /admin/jobs`, `GET /admin/jobs/{id}` |
| `job:prune` | `PRUNE` | `POST /admin/jobs/prune` |

The CLI command `app:jobs:prune` and the `PruneJobs` message check no permission; whoever runs the console or the scheduler may prune.

The bundle requires Symfony SecurityBundle: without it API Platform ignores the `security` expressions and the resource would be open to anyone.

## The voter contract

The bundle declares its permission strings via the container tag `za7_core.permission` (attribute `permission`) on the carrier service `JobPermissions`. A platform bundle can collect this tag and map the permissions to roles in its configuration. The tag is a plain string, so the bundle depends on no such package: without a collector the tag has no effect. For example, a voter configured under `za7_core.permissions` takes:

```yaml
za7_core:
    permissions:
        job:read: [ROLE_ADMIN]
        job:prune: [ROLE_ADMIN]
```

Without any voter that supports the attributes, all access is denied: 403 for authenticated requests, administrators included, and 401 or a login redirect for anonymous ones. This is deliberate: a missing voter fails closed.

## A minimal voter

Without such a platform bundle, the smallest voter grants both permissions to one role:

```php
<?php

declare(strict_types=1);

namespace App\Security;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** @extends Voter<string, mixed> */
final class JobQueueVoter extends Voter
{
    protected function supports(string $attribute, mixed $subject): bool
    {
        return str_starts_with($attribute, 'job:');
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return \in_array('ROLE_ADMIN', $token->getRoleNames(), true);
    }
}
```

With autoconfiguration the voter is registered automatically. `getRoleNames()` does not resolve the role hierarchy; inject `RoleHierarchyInterface` if a parent role should grant the permissions too. The prefix `job:` is short; if the application uses it for permissions of its own, compare the two strings exactly instead.

See also: [resources.md](resources.md#two-meanings-of-jobread), [upgrading.md](upgrading.md)
