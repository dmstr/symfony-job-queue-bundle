<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Input validation

[Documentation index](README.md) · [Package README](../README.md)

```php
public function createAndDispatch(string $type, array $inputData, ?string $operationName = null): Job
```

When an operation name is given, `JobQueueService` validates the input through `Dmstr\OpenApiJsonSchema\Service\InputSchemaValidator` of [dmstr/openapi-json-schema-bundle](https://github.com/dmstr/openapi-json-schema-bundle). Validation runs before the job is stored: on failure no job row is written and no `JobMessage` is dispatched.

## Where the schema comes from

The validator asks the input-schema resolver chain of openapi-json-schema-bundle (`InputSchemaResolverInterface`, services tagged `dmstr_openapi_json_schema.input_resolver`) for the schema of the operation. The same chain documents the operation's OpenAPI request body, so clients see the schema the input is validated against.

The bundle registers one resolver, `dmstr_job_queue.input_schema_resolver`, for the schemas next to its own entity (`src/Entity/Job/prune.input.json`). It does not see the application's directories: the schemas of the application's operations need a resolver of the application, for example an `OperationInputSchemaResolver` of openapi-json-schema-bundle configured for the application's entities. How the resolver maps an operation to a file is described in that bundle's documentation.

## Results

| Case | Result |
|---|---|
| no operation name (`null`) | no validation, the job is created |
| valid input | the job is created with the input unchanged |
| empty input `[]` | validated as an empty JSON object |
| invalid input | `Dmstr\OpenApiJsonSchema\Exception\InputValidationException` (HTTP 422, implements `HttpExceptionInterface`), message `Input validation failed for operation "<name>": <errors>` with a compact JSON error list |
| no schema resolved for the operation, or the schema file is unreadable or not valid JSON | `NoInputSchemaException` of dmstr/openapi-json-schema-bundle (a `\LogicException`, message `No input schema for operation "<name>"`), HTTP 500 through the API |
| input that cannot be encoded as JSON, for example invalid UTF-8 | `\JsonException` |

Every operation whose name is passed therefore needs an input schema. For free-form input, pass no operation name. Code that catches invalid input around job creation catches `HttpExceptionInterface`, `\RuntimeException` or the dependency's `InputRejectedExceptionInterface`; `UnprocessableEntityHttpException` no longer matches since 0.8.1. `\LogicException` is not a `\RuntimeException`, so code that catches `\RuntimeException` around job creation does not catch a missing schema.

See also: [processors.md](processors.md), [pruning.md](pruning.md#input-schema)
