<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Upgrading

[Documentation index](README.md) · [Package README](../README.md)

Steps for the releases that need action. All other changes are listed in the [CHANGELOG](../CHANGELOG.md).

## 0.8.0 to 0.8.1

The bundle requires dmstr/openapi-json-schema-bundle `^0.7.0`. Invalid input to `createAndDispatch()` with an operation name, to the prune operation `job_prune` and to `app:jobs:prune` throws the dependency's `Dmstr\OpenApiJsonSchema\Exception\InputValidationException` instead of `UnprocessableEntityHttpException`, and a malformed JSON prune body throws `MalformedInputException` instead of `BadRequestHttpException`. Status codes (422, 400) and messages are unchanged, so REST clients need no change.

1. Update dmstr/openapi-json-schema-bundle to `^0.7.0` together with this bundle.
2. Replace catches of `UnprocessableEntityHttpException`, `BadRequestHttpException` or `HttpException` around `createAndDispatch()` with `HttpExceptionInterface`, `\RuntimeException` or the dependency's `InputRejectedExceptionInterface`.

## 0.6.x to 0.7.0

`JobQueueService` validates through `InputSchemaValidator` of dmstr/openapi-json-schema-bundle and resolves the schema through its whole resolver chain.

1. Provide an input schema, through a resolver tagged `dmstr_openapi_json_schema.input_resolver`, for every operation whose name is passed to `createAndDispatch()`, or pass no operation name for free-form input. An operation name without a schema now throws `\LogicException` instead of skipping validation, see [input-validation.md](input-validation.md).
2. Switch clients and tests that expect 400 on invalid input to 422 (`UnprocessableEntityHttpException`, `InputValidationException` since 0.8.1).
3. Adjust code that parses the error list in the exception message (compact JSON, `/` no longer escaped) or catches `\RuntimeException` around job creation.

## 0.4.x to 0.5.0

The bundle class is renamed from `Dmstr\SymfonyJobQueue\JobQueueBundle` to `Dmstr\SymfonyJobQueue\SymfonyJobQueueBundle`, the name Symfony Flex derives from the namespace. Replace the class in `config/bundles.php`; there is no alias for the old name. Configuration and services are unchanged.

## 0.3.x to 0.4.0

The job resource checks the permission `job:read` instead of `ROLE_USER`, and PHP >= 8.5 is required.

1. Provide a voter for the attribute `job:read`, see [permissions.md](permissions.md).
2. Grant it to the roles that may read jobs in that voter's configuration, e.g. under `za7_core.permissions` as shown in [permissions.md](permissions.md).
3. Up to 0.3.x every user with `ROLE_USER` could read all jobs. Applications that let ordinary users read jobs either grant them the permission or build their own scoped endpoint.
4. Deploy the voter and the bundle together. Until both are in place, every request to `/admin/jobs` gets 403.

0.6.0 added `job:prune`; grant it as well if operators should prune.

## 0.2.x to 0.3.0

The table `za7_job` is renamed to `dmstr_job`, with explicit index names. Run `bin/console doctrine:migrations:migrate`; without DoctrineMigrationsBundle, rename the table and its indexes yourself as in `migrations/Version20260713120000.php`.

See also: [permissions.md](permissions.md), [input-validation.md](input-validation.md)
