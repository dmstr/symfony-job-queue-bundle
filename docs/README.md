<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Documentation

[Package README](../README.md)

| File | Content |
|---|---|
| [configuration.md](configuration.md) | Entity mapping, Messenger routing, migrations, services |
| [processors.md](processors.md) | Writing a processor, job lifecycle, progress, failures and retries |
| [input-validation.md](input-validation.md) | Validating job input against an operation's JSON Schema |
| [resources.md](resources.md) | The job resource: routes, fields, filters, pagination |
| [pruning.md](pruning.md) | Deleting finished jobs: REST, CLI, scheduler, input schema, result |
| [permissions.md](permissions.md) | Permission attributes, the container tag, writing a voter |
| [upgrading.md](upgrading.md) | Upgrade steps for breaking releases |
| [development.md](development.md) | Running the tests |

Where to start: [configuration.md](configuration.md) and [processors.md](processors.md), then [permissions.md](permissions.md), because without a voter every request to the resource is denied.
