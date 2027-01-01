<p align="center">
    <img src="https://raw.githubusercontent.com/openai-php/client/main/art/example.png" width="600" alt="OpenAI PHP">
    <p align="center">
        <a href="https://github.com/openai-php/client/actions"><img alt="GitHub Workflow Status (main)" src="https://img.shields.io/github/actions/workflow/status/openai-php/client/tests.yml?branch=main&label=tests&style=round-square"></a>
        <a href="https://packagist.org/packages/openai-php/client"><img alt="Total Downloads" src="https://img.shields.io/packagist/dt/openai-php/client"></a>
        <a href="https://packagist.org/packages/openai-php/client"><img alt="Latest Version" src="https://img.shields.io/packagist/v/openai-php/client"></a>
        <a href="https://packagist.org/packages/openai-php/client"><img alt="License" src="https://img.shields.io/github/license/openai-php/client"></a>
    </p>
</p>

------
**OpenAI PHP** is a community-maintained PHP API client that allows you to interact with the [Open AI API](https://platform.openai.com/docs/api-reference/introduction).

- Follow the creator Nuno Maduro:
    - YouTube: **[youtube.com/@nunomaduro](https://www.youtube.com/@nunomaduro)** — Videos every weekday
    - Twitch: **[twitch.tv/enunomaduro](https://www.twitch.tv/enunomaduro)** — Streams (almost) every weekday
    - Twitter / X: **[x.com/enunomaduro](https://x.com/enunomaduro)**
    - LinkedIn: **[linkedin.com/in/nunomaduro](https://www.linkedin.com/in/nunomaduro)**
    - Instagram: **[instagram.com/enunomaduro](https://www.instagram.com/enunomaduro)**
    - Tiktok: **[tiktok.com/@enunomaduro](https://www.tiktok.com/@enunomaduro)**

If you or your business relies on this package, it's important to support the developers who have contributed their time and effort to create and maintain this valuable tool:

- Nuno Maduro: **[github.com/sponsors/nunomaduro](https://github.com/sponsors/nunomaduro)**
- Sandro Gehri: **[github.com/sponsors/gehrisandro](https://github.com/sponsors/gehrisandro)**
- Connor Tumbleson: **[github.com/sponsors/iBotPeaches](https://github.com/sponsors/iBotPeaches)**

## Table of Contents
- [Get Started](#get-started)
- [Usage](#usage)
  - [Models Resource](#models-resource)
  - [Responses Resource](#responses-resource)
  - [Conversations Resource](#conversations-resource)
  - [Conversations Items Resource](#conversations-items-resource)
  - [Containers Resource](#containers-resource)
  - [Containers Files Resource](#containers-files-resource)
  - [Skills Resource](#skills-resource)
  - [Skills Versions Resource](#skills-versions-resource)
  - [Agents Resource](#agents-resource)
  - [Agents Environments Resource](#agents-environments-resource)
  - [Agents Environments Templates Resource](#agents-environments-templates-resource)
  - [Agents Environments Files Resource](#agents-environments-files-resource)
  - [Agents Sessions Resource](#agents-sessions-resource)
  - [Agents Sessions Events Resource](#agents-sessions-events-resource)
  - [Agents History Stores Resource](#agents-history-stores-resource)
  - [Agents History Stores Sessions Resource](#agents-history-stores-sessions-resource)
  - [Agents Memory Stores Resource](#agents-memory-stores-resource)
  - [Agents Memory Stores Notes Resource](#agents-memory-stores-notes-resource)
  - [Vaults Resource](#vaults-resource)
  - [Vaults Credentials Resource](#vaults-credentials-resource)
  - [Chat Resource](#chat-resource)
  - [Chat Messages Resource](#chat-messages-resource)
  - [Audio Resource](#audio-resource)
  - [Embeddings Resource](#embeddings-resource)
  - [Files Resource](#files-resource)
  - [Uploads Resource](#uploads-resource)
  - [Uploads Parts Resource](#uploads-parts-resource)
  - [FineTuning Resource](#finetuning-resource)
  - [Decisions Resource](#decisions-resource)
  - [Moderations Resource](#moderations-resource)
  - [Content Provenance Checks Resource](#content-provenance-checks-resource)
  - [Images Resource](#images-resource)
  - [Vector Stores Resource](#vector-stores-resource)
  - [Vector Stores Files Resource](#vector-store-files-resource)
  - [Vector Stores File Batches Resource](#vector-store-file-batches-resource)
  - [Batches Resource](#batches-resource)
  - [Webhooks Resource](#webhooks-resource)
  - [Webhooks Event Types Resource](#webhooks-event-types-resource)
  - [Live Sessions](#live-sessions)
  - [Realtime Ephemeral Keys](#realtime-ephemeral-keys)
  - [Organization Usage and Costs](#organization-usage-and-costs)
  - [Completions Resource (legacy)](#completions-resource-legacy)
  - [Image variations (deprecated)](#image-variations-deprecated)
  - [Assistants Resource (deprecated)](#assistants-resource-deprecated)
  - [Thread Resource (deprecated)](#threads-resource-deprecated)
  - [Thread Messages Resource (deprecated)](#thread-messages-resource-deprecated)
  - [Thread Runs Resource (deprecated)](#thread-runs-resource-deprecated)
  - [Thread Runs Steps Resource (deprecated)](#thread-run-steps-resource-deprecated)
  - [FineTunes Resource (deprecated)](#finetunes-resource-deprecated)
  - [Edits Resource (deprecated)](#edits-resource-deprecated)
- [Meta Information](#meta-information)
- [Events](#events)
- [Troubleshooting](#troubleshooting)
- [Testing](#testing)
- [Webhooks][#webhooks]
- [Services](#services)
  - [Azure](#azure)

## Get Started

> **Requires [PHP 8.2+](https://www.php.net/releases/)**

First, install OpenAI via the [Composer](https://getcomposer.org/) package manager:

```bash
composer require openai-php/client
```

Ensure that the `php-http/discovery` composer plugin is allowed to run or install a client manually if your project does not already have a PSR-18 client integrated.
```bash
composer require guzzlehttp/guzzle
```

Then, interact with OpenAI's API:

```php
$yourApiKey = getenv('YOUR_API_KEY');
$client = OpenAI::client($yourApiKey);

$response = $client->responses()->create([
    'model' => 'gpt-6-luna',
    'input' => 'Hello!',
]);

echo $response->outputText; // Hello! How can I assist you today?
```

If necessary, it is possible to configure and create a separate client.

```php
$yourApiKey = getenv('YOUR_API_KEY');

$client = OpenAI::factory()
    ->withApiKey($yourApiKey)
    ->withOrganization('your-organization') // default: null
    ->withProject('Your Project') // default: null
    ->withAdminApiKey(getenv('YOUR_ADMIN_API_KEY')) // default: null, only used for the usage and the costs of the organization
    ->withBaseUri('openai.example.com/v1') // default: api.openai.com/v1
    ->withHttpClient($httpClient = new \GuzzleHttp\Client([])) // default: HTTP client found using PSR-18 HTTP Client Discovery
    ->withHttpHeader('X-My-Header', 'foo')
    ->withQueryParam('my-param', 'bar')
    ->withStreamHandler(fn (RequestInterface $request): ResponseInterface => $httpClient->send($request, [
        'stream' => true // Allows to provide a custom stream handler for the http client.
    ]))
    ->withEventDispatcher($eventDispatcher) // default: null, see the "Events" section
    ->make();
```

Use `withHttpHeaders()` for headers that vary between calls, such as a request or trace ID. It returns a client that uses the same HTTP client and stream handler. Header names are case-insensitive, and the original client's configuration stays available for other requests.

```php
$response = $client->withHttpHeaders([
    'X-Client-Request-Id' => $requestId,
])->responses()->create([
    'model' => 'gpt-6-luna',
    'input' => 'Hello!',
]);
```

## Usage

### `Models` Resource

#### `list`

Lists the currently available models, and provides basic information about each one such as the owner and availability.

```php
$response = $client->models()->list();

$response->object; // 'list'

foreach ($response->data as $result) {
    $result->id; // 'gpt-6-luna'
    $result->object; // 'model'
    // ...
}

$response->toArray(); // ['object' => 'list', 'data' => [...]]
```

#### `retrieve`

Retrieves a model instance, providing basic information about the model such as the owner and permissioning.

```php
$response = $client->models()->retrieve('gpt-6-luna');

$response->id; // 'gpt-6-luna'
$response->object; // 'model'
$response->created; // 1642018370
$response->ownedBy; // 'openai'
$response->shutdownDate; // null, or e.g. '2027-01-14' once a shutdown is announced

$response->toArray(); // ['id' => 'gpt-6-luna', ...]
```

#### `delete`

Delete a fine-tuned model.

```php
$response = $client->models()->delete('curie:ft-acmeco-2021-03-03-21-44-20');

$response->id; // 'curie:ft-acmeco-2021-03-03-21-44-20'
$response->object; // 'model'
$response->deleted; // true

$response->toArray(); // ['id' => 'curie:ft-acmeco-2021-03-03-21-44-20', ...]
```

### `Responses` Resource

#### `create`

Creates a model response. Provide text or image inputs to generate text or JSON outputs. Have the model call your own custom code or use built-in tools like web search or file search to use your own data as input for the model's response.

```php
$response = $client->responses()->create([
    'model' => 'gpt-6-luna',
    'tools' => [
        [
            'type' => 'web_search'
        ]
    ],
    'input' => "what was a positive news story from today?",
    'reasoning' => ['effort' => 'none'],
    'temperature' => 0.7,
    'max_output_tokens' => 150,
    'tool_choice' => 'auto',
    'parallel_tool_calls' => true,
    'store' => true,
    'metadata' => [
        'user_id' => '123',
        'session_id' => 'abc456'
    ]
]);

$response->id; // 'resp_67ccd2bed1ec8190b14f964abc054267'
$response->object; // 'response'
$response->createdAt; // 1741476542
$response->status; // 'completed'
$response->model; // 'gpt-6-luna'
$response->outputText; // 'The combined response text of any `output_text` content.'

foreach ($response->output as $output) {
    $output->type; // 'message'
    $output->id; // 'msg_67ccd2bf17f0819081ff3bb2cf6508e6'
    $output->status; // 'completed'
    $output->role; // 'assistant'
    
    foreach ($output->content as $content) {
        $content->type; // 'output_text'
        $content->text; // The response text
        $content->annotations; // Any annotations in the response
    }
}

$response->usage->inputTokens; // 36
$response->usage->outputTokens; // 87
$response->usage->totalTokens; // 123

$response->toArray(); // ['id' => 'resp_67ccd2bed1ec8190b14f964abc054267', ...]
```

Create a model response with a function tool.

```php
$response = $client->responses()->create([
    'model' => 'gpt-6-luna',
    'tools' => [
        [
            'type' => 'function',
            'name' => 'get_temperature',
            'description' => 'Get the current temperature in a given location',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'location' => [
                        'type' => 'string',
                        'description' => 'The city and state, e.g. San Francisco, CA',
                    ],
                    'unit' => [
                        'type' => 'string',
                        'enum' => ['celsius', 'fahrenheit'],
                    ],
                ],
                'required' => ['location'],
            ],
        ]
    ],
    'input' => "What is the temperature in Rio Grande do Norte, Brazil?",
]);

foreach ($response->output as $item) {
    if ($item->type === 'function_call') {
        $name = $item->name ?? null;
        $args = json_decode($item->arguments ?? '{}', true) ?: [];

        if ($name === 'get_temperature') {
            // ✅ Call your custom function here with the extracted arguments
            // Example:
            // $temperature = get_temperature($args['location'], $args['unit'] ?? 'celsius');
            // Then, send the result back to the model if needed.
        }
    }
}
```

Check the input and the output for harmful content in the same request. `chat()` has the same option, with a list of `results` for each side.

```php
$response = $client->responses()->create([
    'model' => 'gpt-5.4',
    'input' => 'Write a friendly reply to this customer.',
    'moderation' => ['model' => 'omni-moderation-latest'],
]);

$moderation = $response->moderation->input; // Or ->output

if ($moderation->type === 'moderation_result') { // Or 'error'
    $moderation->flagged; // false
    $moderation->categories['violence']->score; // 0.0000068148
}
```

Create a response with hosted shell and an uploaded skill. See [Shell](https://developers.openai.com/api/docs/guides/tools-shell) and [Skills](https://developers.openai.com/api/docs/guides/tools-skills) for the execution environments and attachment formats.

```php
$response = $client->responses()->create([
    'model' => 'gpt-5.4',
    'tools' => [
        [
            'type' => 'shell',
            'environment' => [
                'type' => 'container_auto',
                'skills' => [
                    ['type' => 'skill_reference', 'skill_id' => 'skill_abc123'],
                ],
            ],
        ],
    ],
    'input' => 'Use the uploaded skill to count these words: one two three.',
]);

foreach ($response->output as $item) {
    if ($item->type === 'shell_call') {
        $item->action->commands; // Shell commands requested by the model
        $item->action->timeoutMs; // Optional execution timeout
        $item->environment; // Local environment or container reference
    }

    if ($item->type === 'shell_call_output') {
        foreach ($item->output as $output) {
            $output->stdout;
            $output->stderr;
            $output->outcome->type; // 'exit' or 'timeout'

            if ($output->outcome->type === 'exit') {
                $output->outcome->exitCode;
            }
        }
    }
}

$response->toArray();
```

Hosted shell runs on OpenAI. An automatically provisioned container can appear as `container_reference` in the response. Attachments may also use `inline` with a base64 ZIP source. With `environment.type = local`, your application executes the commands and supplies `shell_call_output` items; the client only parses and serializes these data structures.

#### `create streamed`

When you create a Response with stream set to true, the server will emit server-sent events to the client as the Response is generated. All events and their payloads can be found in [OpenAI docs](https://platform.openai.com/docs/api-reference/responses-streaming).

```php
$stream = $client->responses()->createStreamed([
    'model' => 'gpt-6-luna',
    'tools' => [
        [
            'type' => 'web_search'
        ]
    ],
    'input' => "what was a positive news story from today?",
]);

foreach ($stream as $response) {
    $response->event; // 'response.created'
}
```

#### `retrieve`

Retrieves a model response with the given ID.

```php
$response = $client->responses()->retrieve('resp_67ccd2bed1ec8190b14f964abc054267', [
    'include' => ['web_search_call.action.sources'],
]);

$response->id; // 'resp_67ccd2bed1ec8190b14f964abc054267'
$response->object; // 'response'
$response->createdAt; // 1741476542
$response->status; // 'completed'
$response->error; // null
$response->incompleteDetails; // null
$response->instructions; // null
$response->maxOutputTokens; // null
$response->model; // 'gpt-4o-mini-2024-07-18"'
$response->parallelToolCalls; // true
$response->previousResponseId; // null
$response->store; // true
$response->temperature; // 1.0
$response->toolChoice; // 'auto'
$response->topP; // 1.0
$response->truncation; // 'disabled'

$response->toArray(); // ['id' => 'resp_67ccd2bed1ec8190b14f964abc054267', ...]
```

#### `retrieve streamed`

When you retrieve a Response with stream set to true, the server will emit server-sent events to the client as the Response is generated. All events and their payloads can be found in [OpenAI docs](https://platform.openai.com/docs/api-reference/responses-streaming).

To resume a background response after a dropped connection, pass the sequence number of the last event you handled as `starting_after`.

```php
foreach ($client->responses()->createStreamed([...$parameters, 'background' => true, 'store' => true]) as $response) {
    $lastEvent = $response->response->sequenceNumber ?? $lastEvent;
    // the connection drops
}

$stream = $client->responses()->retrieveStreamed('resp_67ccd2bed1ec8190b14f964abc054267', [
    'starting_after' => $lastEvent,
]);

foreach ($stream as $response) {
    $response->event; // 'response.reasoning_summary_text.delta'
}
```

#### `cancel`

Cancel a model response (background request) with the given ID.

```php
$response = $client->responses()->cancel('resp_67ccd2bed1ec8190b14f964abc054267');

$response->id; // 'resp_67ccd2bed1ec8190b14f964abc054267'
$response->status; // 'canceled'

$response->toArray(); // ['id' => 'resp_67ccd2bed1ec8190b14f964abc054267', 'status' => 'canceled', ...]
```

#### `delete`

Deletes a model response with the given ID.

```php
$response = $client->responses()->delete('resp_67ccd2bed1ec8190b14f964abc054267');

$response->id; // 'resp_67ccd2bed1ec8190b14f964abc054267'
$response->object; // 'response'
$response->deleted; // true

$response->toArray(); // ['id' => 'resp_67ccd2bed1ec8190b14f964abc054267', 'deleted' => true, ...]
```

#### `compact`

Compacts a long conversation: the user messages stay as they are, and everything else becomes one encrypted `compaction` item. Send the output as the `input` of the next request instead of the whole history. More in the [OpenAI docs](https://developers.openai.com/api/reference/resources/responses/methods/compact).

```php
$response = $client->responses()->compact([
    'model' => 'gpt-5.6-sol',
    'previous_response_id' => 'resp_67ccd2bed1ec8190b14f964abc054267',
]);

$response->object; // 'response.compaction'

foreach ($response->output as $item) {
    $item->type; // 'message' for each user message, then 'compaction'
}

$response->usage->totalTokens; // 577
```

#### `list`

Lists input items for a response with the given ID. All events and their payloads can be found in [OpenAI docs](https://platform.openai.com/docs/api-reference/responses/list).

```php
$response = $client->responses()->list('resp_67ccd2bed1ec8190b14f964abc054267', [
    'limit' => 10,
    'order' => 'desc'
]);

$response->object; // 'list'

foreach ($response->data as $item) {
    $item->type; // 'message'
    $item->id; // 'msg_680bf4e8c1948192b64abf0bad54b30806e0834f49400fc3'
    $item->status; // 'completed'
    $item->role; // 'user'
}

$response->firstId; // 'msg_680bf4e8c1948192b64abf0bad54b30806e0834f49400fc3'
$response->lastId; // 'msg_680bf4e8c1948192b64abf0bad54b30806e0834f49400fc3'
$response->hasMore; // false

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `inputTokens`

Counts the input tokens of a request before sending it. It takes the same parameters as `create`. More in the [OpenAI docs](https://developers.openai.com/api/docs/guides/token-counting).

```php
$response = $client->responses()->inputTokens()->count([
    'model' => 'gpt-6-luna',
    'input' => 'Tell me a joke.',
]);

$response->object; // 'response.input_tokens'
$response->inputTokens; // 11

$response->toArray(); // ['object' => 'response.input_tokens', 'input_tokens' => 11]
```

### `Conversations` Resource

#### `create`

Create a conversation.

```php
$response = $client->conversations()->create([
    'metadata' => ['topic' => 'demo'],
    'items' => [
        [
            'type' => 'message',
            'role' => 'user',
            'content' => 'Hello!'
        ],
    ],
]);

$response->id; // 'conv_123'
$response->object; // 'conversation'
$response->createdAt; // 1741900000
$response->metadata; // ['topic' => 'demo']

$response->toArray(); // ['id' => 'conv_123', 'object' => 'conversation', ...]
```

#### `retrieve`

Retrieve a conversation by ID.

```php
$response = $client->conversations()->retrieve('conv_123');

$response->id; // 'conv_123'
$response->object; // 'conversation'
$response->createdAt; // 1741900000

$response->toArray(); // ['id' => 'conv_123', 'object' => 'conversation', ...]
```

#### `update`

Update a conversation by ID.

```php
$response = $client->conversations()->update('conv_123', [
    'metadata' => ['foo' => 'bar'],
]);

$response->id; // 'conv_123'
$response->metadata; // ['foo' => 'bar']
```

#### `delete`

Delete a conversation by ID.

```php
$response = $client->conversations()->delete('conv_123');

$response->id; // 'conv_123'
$response->object; // 'conversation.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'conv_123', 'object' => 'conversation.deleted', 'deleted' => true]
```

### `Conversations Items` Resource

#### `create`

Create items for a conversation.

```php
$response = $client->conversations()->items()->create('conv_123', [
    'items' => [
        [
            'role' => 'system',
            'content' => 'Refer to me as PHPBot.',
        ],
    ],
]);

foreach ($response->data as $listItem) {
    $listItem->item; // The created item (e.g., message)
}

$response->firstId; // 'msg_abc'
$response->lastId; // 'msg_abc'
$response->hasMore; // false

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `list`

List items for a conversation.

```php
$response = $client->conversations()->items()->list('conv_123', [
    'limit' => 10,
]);

$response->object; // 'list'
```

#### `retrieve`

Retrieve a specific item from a conversation.

```php
$response = $client->conversations()->items()->retrieve('conv_123', 'msg_abc', [
    'include' => ['step_details'],
]);

$response->item->id; // 'msg_abc'
$response->item->type; // 'message'
$response->item->status; // 'completed'
```

#### `delete`

Delete a specific item from a conversation. Returns the updated conversation.

```php
$response = $client->conversations()->items()->delete('conv_123', 'msg_abc');

$response->id; // 'conv_123'
$response->object; // 'conversation'
```

### `Containers` Resource

#### `create`

Creates a container for use with the Code Interpreter tool.

```php
$response = $client->containers()->create([
    'name' => 'My Container',
    'expires_after' => [
        'anchor' => 'last_active_at',
        'minutes' => 60,
    ],
]);

$response->id; // 'container_abc123'
$response->object; // 'container'
$response->createdAt; // 1690000000
$response->status; // 'active'
$response->expiresAfter->anchor; // 'last_active_at'
$response->expiresAfter->minutes; // 60
$response->lastActiveAt; // 1690001000
$response->name; // 'My Container'

$response->toArray(); // ['id' => 'container_abc123', 'object' => 'container', ...]
```

#### `list`

Returns a list of containers.

```php
$response = $client->containers()->list([
    'limit' => 10,
    'order' => 'desc',
]);

$response->object; // 'list'

foreach ($response->data as $container) {
    $container->id; // 'container_abc123'
    $container->object; // 'container'
    $container->createdAt; // 1690000000
    $container->status; // 'active'
    $container->expiresAfter->anchor; // 'last_active_at'
    $container->expiresAfter->minutes; // 60
    $container->lastActiveAt; // 1690001000
    $container->name; // 'Test Container'
}

$response->firstId; // 'container_abc123'
$response->lastId; // 'container_def456'
$response->hasMore; // false

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `retrieve`

Retrieves a container with the given ID.

```php
$response = $client->containers()->retrieve('container_abc123');

$response->id; // 'container_abc123'
$response->object; // 'container'
$response->createdAt; // 1690000000
$response->status; // 'active'
$response->expiresAfter->anchor; // 'last_active_at'
$response->expiresAfter->minutes; // 60
$response->lastActiveAt; // 1690001000
$response->name; // 'Test Container'

$response->toArray(); // ['id' => 'container_abc123', 'object' => 'container', ...]
```

#### `delete`

Delete a container with the given ID.

```php
$response = $client->containers()->delete('container_abc123');

$response->id; // 'container_abc123'
$response->object; // 'container'
$response->deleted; // true

$response->toArray(); // ['id' => 'container_abc123', 'object' => 'container', 'deleted' => true]
```

### `Containers Files` Resource

#### `create`

Create or upload a file into a container.

```php
$response = $client->containers()->files()->create('container_abc123', [
    'file' => fopen('path/to/local-file.txt', 'r'),
]);
$response = $client->containers()->files()->create('container_abc123', [
    'file_id' => 'file_XjGxS3KTG0uNmNOK362iJua3',
]);

$response->id; // 'cfile_682e0e8a43c88191a7978f477a09bdf5'
$response->object; // 'container.file'
$response->createdAt; // 1747848842
$response->bytes; // 880
$response->containerId; // 'container_abc123'
$response->path; // '/mnt/data/local-file.txt'
$response->source; // 'user'

$response->toArray(); // ['id' => 'cfile_...', 'object' => 'container.file', ...]
```

> [!NOTE]
> You must provide either `file` or `file_id`, but not both.

#### `list`

Returns a list of files in the container.

```php
$response = $client->containers()->files()->list('container_abc123', [
    'limit' => 10,
    'order' => 'desc',
]);

$response->object; // 'list'

foreach ($response->data as $file) {
    $file->id; // 'cfile_682e0e8a43c88191a7978f477a09bdf5'
    $file->object; // 'container.file'
    $file->createdAt; // 1747848842
    $file->bytes; // 880
    $file->containerId; // 'container_abc123'
    $file->path; // '/mnt/data/...' 
    $file->source; // 'user'
}

$response->firstId; // 'cfile_...'
$response->lastId; // 'cfile_...'
$response->hasMore; // false

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `retrieve`

Retrieve information about a container file.

```php
$response = $client->containers()->files()->retrieve('container_abc123', 'cfile_682e0e8a43c88191a7978f477a09bdf5');

$response->id; // 'cfile_682e0e8a43c88191a7978f477a09bdf5'
$response->object; // 'container.file'
$response->createdAt; // 1747848842
$response->bytes; // 880
$response->containerId; // 'container_abc123'
$response->path; // '/mnt/data/...'
$response->source; // 'user'

$response->toArray(); // ['id' => 'cfile_...', 'object' => 'container.file', ...]
```

#### `retrieve content`

Returns the raw content of the specified container file.

```php
$content = $client->containers()->files()->content('container_abc123', 'cfile_682e0e8a43c88191a7978f477a09bdf5');
// $content => string
```

#### `delete`

Delete a container file.

```php
$response = $client->containers()->files()->delete('container_abc123', 'cfile_682e0e8a43c88191a7978f477a09bdf5');

$response->id; // 'cfile_682e0e8a43c88191a7978f477a09bdf5'
$response->object; // 'container.file.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'cfile_...', 'object' => 'container.file.deleted', 'deleted' => true]
```

### `Skills` Resource

Skills give an agent reusable instructions and supporting files. Upload a skill either as a zip bundle or as a directory of files, then reference it from the Responses API shell tool via `skill_reference`.

#### `create`

Creates a skill from a zip bundle, or from several files that share a single top-level folder.

```php
use OpenAI\ValueObjects\File;

// Zip upload
$response = $client->skills()->create([
    'files' => fopen('basic_math.zip', 'r'),
]);

// Directory upload: the folder has to be part of each file name, which only `File` keeps
$response = $client->skills()->create([
    'files' => [
        File::from(fopen('basic_math/SKILL.md', 'r'), 'basic_math/SKILL.md'),
        File::from(fopen('basic_math/calculate.py', 'r'), 'basic_math/calculate.py'),
    ],
]);

$response->id; // 'skill_abc123'
$response->name; // 'basic-math'
$response->defaultVersion; // '1'
$response->latestVersion; // '1'

$response->toArray(); // ['id' => 'skill_abc123', ...]
```

#### `list`

Lists the skills in the current project.

```php
$response = $client->skills()->list([
    'limit' => 10,
]);

$response->object; // 'list'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'skill_abc123'
    $result->name; // 'basic-math'
}

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `retrieve`

Retrieves a skill by its ID.

```php
$response = $client->skills()->retrieve('skill_abc123');

$response->id; // 'skill_abc123'
$response->description; // 'Add or multiply numbers.'

$response->toArray(); // ['id' => 'skill_abc123', ...]
```

#### `update`

Updates the default version pointer for a skill.

```php
$response = $client->skills()->update('skill_abc123', [
    'default_version' => '2',
]);

$response->defaultVersion; // '2'
```

#### `content`

Downloads the zip bundle for a skill's default version.

```php
$zip = $client->skills()->content('skill_abc123');

file_put_contents('basic_math.zip', $zip);
```

#### `delete`

Deletes a skill and all of its versions.

```php
$response = $client->skills()->delete('skill_abc123');

$response->id; // 'skill_abc123'
$response->object; // 'skill.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'skill_abc123', ...]
```

### `Skills Versions` Resource

#### `create`

Creates a new immutable version of a skill. Pass `default` to make it the default version.

```php
$response = $client->skills()->versions()->create('skill_abc123', [
    'files' => fopen('basic_math_v2.zip', 'r'),
    'default' => 'true',
]);

$response->id; // 'skillver_abc123'
$response->version; // '2'

$response->toArray(); // ['id' => 'skillver_abc123', ...]
```

#### `list`

Lists the versions of a skill.

```php
$response = $client->skills()->versions()->list('skill_abc123', [
    'order' => 'desc',
]);

foreach ($response->data as $result) {
    $result->version; // '2'
}
```

#### `retrieve`

Retrieves a specific version of a skill.

```php
$response = $client->skills()->versions()->retrieve('skill_abc123', '2');

$response->skillId; // 'skill_abc123'
$response->version; // '2'
```

#### `content`

Downloads the zip bundle for a specific skill version.

```php
$zip = $client->skills()->versions()->content('skill_abc123', '2');
```

#### `delete`

Deletes a skill version. The default version cannot be deleted; set another default first.

```php
$response = $client->skills()->versions()->delete('skill_abc123', '1');

$response->object; // 'skill.version.deleted'
$response->deleted; // true
```

### `Agents` Resource

> [!NOTE]
> The Agents API is in beta. The client sends the required `OpenAI-Beta: agents=v1` header for you.

#### `create`

Creates a reusable agent.

```php
$response = $client->agents()->create([
    'model' => 'gpt-5.4',
    'name' => 'Support Agent',
    'instructions' => 'Answer billing questions.',
    'tools' => [
        [
            'type' => 'function',
            'name' => 'get_invoice',
            'description' => 'Look up an invoice by its number.',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'number' => ['type' => 'string'],
                ],
                'required' => ['number'],
            ],
        ],
    ],
]);

$response->id; // 'agent_abc123'
$response->object; // 'agent'
$response->model; // 'gpt-5.4'
$response->name; // 'Support Agent'
$response->text->verbosity; // 'medium'
$response->tools; // [['type' => 'function', 'name' => 'get_invoice', ...]]

$response->toArray(); // ['id' => 'agent_abc123', ...]
```

#### `list`

Lists the reusable agents in the current project.

```php
$response = $client->agents()->list([
    'limit' => 10,
]);

$response->object; // 'list'
$response->firstId; // 'agent_abc123'
$response->lastId; // 'agent_abc123'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'agent_abc123'
    $result->name; // 'Support Agent'
}

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `retrieve`

Retrieves a reusable agent by its ID.

```php
$response = $client->agents()->retrieve('agent_abc123');

$response->id; // 'agent_abc123'
$response->instructions; // 'Answer billing questions.'

$response->toArray(); // ['id' => 'agent_abc123', ...]
```

#### `update`

Updates a reusable agent.

```php
$response = $client->agents()->update('agent_abc123', [
    'reasoning' => [
        'effort' => 'low',
    ],
]);

$response->reasoning->effort; // 'low'
$response->updatedAt; // 1760000100
```

#### `delete`

Deletes a reusable agent.

```php
$response = $client->agents()->delete('agent_abc123');

$response->id; // 'agent_abc123'
$response->object; // 'agent.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'agent_abc123', ...]
```

### `Agents Environments` Resource

> [!NOTE]
> The Agents API is in beta. The client sends the required `OpenAI-Beta: agents=v1` header for you.

#### `create`

Creates an OpenAI-hosted environment for agent sessions. This requires access to the prewarming beta.

```php
$response = $client->agents()->environments()->create([
    'environment' => [
        'type' => 'openai_hosted',
        'environment_template_id' => 'envtmpl_abc123',
    ],
]);

$response->id; // 'env_abc123'
$response->object; // 'agent.environment'
$response->status; // 'pending'

$response->toArray(); // ['id' => 'env_abc123', ...]
```

#### `list`

Lists the agent environments in the current project.

```php
$response = $client->agents()->environments()->list([
    'limit' => 10,
]);

foreach ($response->data as $result) {
    $result->id; // 'env_abc123'
    $result->status; // 'ready'
}
```

#### `retrieve`

Retrieves an agent environment by its ID.

```php
$response = $client->agents()->environments()->retrieve('env_abc123');

$response->status; // 'ready'
$response->skills; // [['type' => 'skill_reference', 'skill_id' => 'skill_abc123', ...]]
```

### `Agents Environments Templates` Resource

#### `create`

Creates a reusable environment template. Environment variables and setup commands are write-only and are never returned.

```php
$response = $client->agents()->environments()->templates()->create([
    'name' => 'Python data tools',
    'packages' => ['python' => ['requests']],
    'network' => [
        'access' => 'restricted',
        'allowed_domains' => ['pypi.org', 'files.pythonhosted.org'],
    ],
    'setup_commands' => [
        ['command' => 'pip list'],
    ],
]);

$response->id; // 'envtmpl_abc123'
$response->object; // 'agent.environment.template'
$response->packages->python; // ['requests']
$response->network->allowedDomains; // ['pypi.org', 'files.pythonhosted.org']

$response->toArray(); // ['id' => 'envtmpl_abc123', ...]
```

#### `list`

Lists the environment templates in the current project.

```php
$response = $client->agents()->environments()->templates()->list([
    'limit' => 10,
]);

foreach ($response->data as $result) {
    $result->id; // 'envtmpl_abc123'
    $result->name; // 'Python data tools'
}
```

#### `retrieve`

Retrieves an environment template by its ID.

```php
$response = $client->agents()->environments()->templates()->retrieve('envtmpl_abc123');

$response->name; // 'Python data tools'
$response->desktop->enabled; // false
```

#### `update`

Updates an environment template.

```php
$response = $client->agents()->environments()->templates()->update('envtmpl_abc123', [
    'desktop' => ['enabled' => true],
]);

$response->desktop->enabled; // true
```

#### `delete`

Deletes an environment template.

```php
$response = $client->agents()->environments()->templates()->delete('envtmpl_abc123');

$response->object; // 'agent.environment.template.deleted'
$response->deleted; // true
```

### `Agents Environments Files` Resource

These endpoints work on an environment that is connected to a session.

#### `create`

Writes a file into the environment, replacing any file at the same path.

```php
$response = $client->agents()->environments()->files()->create('env_abc123', [
    'type' => 'inline',
    'path' => '/workspace/hello.txt',
    'data' => base64_encode("hello\n"),
]);

$response->path; // '/workspace/hello.txt'
$response->sizeBytes; // 6
```

#### `list`

Lists the files in the environment. Pass `next` back as `page` to get the following page.

```php
$response = $client->agents()->environments()->files()->list('env_abc123', [
    'path' => '/workspace',
]);

foreach ($response->data as $result) {
    $result->path; // '/workspace/hello.txt'
}

$response->hasMore; // false
$response->next; // null
```

### `Agents Sessions` Resource

> [!NOTE]
> The Agents API is in beta. The client sends the required `OpenAI-Beta: agents=v1` header for you.

#### `create`

Creates a session that runs an agent. Sessions without an environment need an initial input.

```php
$response = $client->agents()->sessions()->create([
    'agent_id' => 'agent_abc123',
    'environment' => ['type' => 'none'],
    'input' => 'Summarise the latest invoice.',
]);

$response->id; // 'sess_abc123'
$response->object; // 'agent.session'
$response->status; // 'in_progress'
$response->agent->model; // 'gpt-5.4-mini'

$response->toArray(); // ['id' => 'sess_abc123', ...]
```

#### `createStreamed`

Creates a session and streams its events as they happen. An `error` event throws an `OpenAI\Exceptions\ErrorException`.

A session goes `idle` between turns whether or not the turn succeeded, so wait for the root turn to end: its `subagentId` is `null`, while subagents report turns of their own.

```php
use OpenAI\Responses\Agents\Sessions\Streaming\OutputTextDelta;
use OpenAI\Responses\Agents\Sessions\Streaming\Turn;

$stream = $client->agents()->sessions()->createStreamed([
    'agent_id' => 'agent_abc123',
    'environment' => ['type' => 'none'],
    'input' => 'Summarise the latest invoice.',
]);

foreach ($stream as $response) {
    if ($response->response instanceof OutputTextDelta) {
        echo $response->response->delta;
    }

    if (! $response->response instanceof Turn || $response->response->turn->subagentId !== null) {
        continue;
    }

    if ($response->event === 'agent.session.turn.completed') {
        break;
    }

    if (in_array($response->event, ['agent.session.turn.failed', 'agent.session.turn.cancelled'], true)) {
        throw new RuntimeException($response->response->turn->error['message'] ?? 'The turn did not complete.');
    }
}
```

#### `list`

Lists the sessions in the current project.

```php
$response = $client->agents()->sessions()->list([
    'agent_id' => 'agent_abc123',
    'limit' => 10,
]);

foreach ($response->data as $result) {
    $result->id; // 'sess_abc123'
    $result->status; // 'idle'
}
```

#### `retrieve`

Retrieves a session by its ID.

```php
$response = $client->agents()->sessions()->retrieve('sess_abc123');

$response->status; // 'idle'
$response->requiredActions; // []
$response->usage?->totalTokens; // 7377
```

#### `update`

Updates a session's metadata or agent settings.

```php
$response = $client->agents()->sessions()->update('sess_abc123', [
    'agent' => ['reasoning' => ['effort' => 'low']],
]);

$response->agent->reasoning->effort; // 'low'
```

#### `delete`

Deletes a session.

```php
$response = $client->agents()->sessions()->delete('sess_abc123');

$response->object; // 'agent.session.deleted'
$response->deleted; // true
```

### `Agents Sessions Events` Resource

#### `create`

Sends input to a session, such as a user message, a function call result or a cancellation. The API accepts the events and processes them in the background, so this returns nothing. Retrieve the session to follow its status.

```php
$client->agents()->sessions()->events()->create('sess_abc123', [
    'events' => [
        [
            'type' => 'agent.session.input.message',
            'input' => [
                [
                    'role' => 'user',
                    'content' => [
                        ['type' => 'input_text', 'text' => 'And the one before that?'],
                    ],
                ],
            ],
        ],
    ],
]);
```

#### `stream`

Streams the live events of a session. The connection stays open between turns, so stop reading once the turn you're waiting for ends. Open the stream before sending input, so the turn's first events aren't missed.

```php
use OpenAI\Responses\Agents\Sessions\Streaming\Turn;

$stream = $client->agents()->sessions()->events()->stream('sess_abc123');

$client->agents()->sessions()->events()->create('sess_abc123', [
    'events' => [
        [
            'type' => 'agent.session.input.message',
            'input' => [['role' => 'user', 'content' => [['type' => 'input_text', 'text' => 'And the one before that?']]]],
        ],
    ],
]);

foreach ($stream as $response) {
    if ($response->response instanceof Turn && $response->response->turn->subagentId === null
        && in_array($response->event, ['agent.session.turn.completed', 'agent.session.turn.failed', 'agent.session.turn.cancelled'], true)) {
        $response->response->turn->status; // 'completed'
        $response->response->usage?->totalTokens; // 7377

        break;
    }
}
```

### `Agents History Stores` Resource

> [!NOTE]
> The Agents API is in beta. The client sends the required `OpenAI-Beta: agents=v1` header for you.

A history store indexes past agent sessions, so an agent with the `history` tool can search and read them. Point the tool at a store with `['type' => 'history', 'store_id' => 'histstore_abc123']`, or leave out `store_id` to have one created for you.

#### `create`

Creates a history store.

```php
$response = $client->agents()->historyStores()->create([
    'name' => 'Support history',
    'metadata' => ['team' => 'support'],
]);

$response->id; // 'histstore_abc123'
$response->name; // 'Support history'
$response->metadata; // ['team' => 'support']

$response->toArray(); // ['id' => 'histstore_abc123', ...]
```

#### `list`

Lists the history stores in the current project. Pass `next` from the previous page as `page` to continue.

```php
$response = $client->agents()->historyStores()->list([
    'limit' => 10,
]);

foreach ($response->data as $result) {
    $result->id; // 'histstore_abc123'
    $result->name; // 'Support history'
}

$response->next; // null
```

#### `retrieve`

Retrieves a history store.

```php
$response = $client->agents()->historyStores()->retrieve('histstore_abc123');

$response->name; // 'Support history'
```

#### `update`

Updates a history store's name or metadata.

```php
$response = $client->agents()->historyStores()->update('histstore_abc123', [
    'name' => 'Customer history',
]);

$response->name; // 'Customer history'
```

#### `delete`

Deletes a history store. The sessions it indexed are not deleted.

```php
$response = $client->agents()->historyStores()->delete('histstore_abc123');

$response->id; // 'histstore_abc123'
$response->deleted; // true
```

### `Agents History Stores Sessions` Resource

#### `list`

Lists the sessions enrolled in a history store. A page can hold fewer than `limit` sessions, or none, while `has_more` is still `true`, so keep passing `next` as `page` until it is `null`.

```php
$response = $client->agents()->historyStores()->sessions()->list('histstore_abc123', [
    'limit' => 10,
]);

foreach ($response->data as $session) {
    $session->id; // 'sess_abc123'
    $session->status; // 'idle'
}

$response->next; // 'cursor_abc123'
```

### `Agents Memory Stores` Resource

> [!NOTE]
> The Agents API is in beta. The client sends the required `OpenAI-Beta: agents=v1` header for you.

#### `create`

Creates a memory store, where agents keep notes that last across sessions.

```php
$response = $client->agents()->memoryStores()->create([
    'name' => 'Support memory',
    'metadata' => ['team' => 'support'],
]);

$response->id; // 'memstore_abc123'
$response->name; // 'Support memory'
$response->metadata; // ['team' => 'support']

$response->toArray(); // ['id' => 'memstore_abc123', ...]
```

#### `list`

Lists the memory stores in the current project. Pass `next` from the previous page as `page` to continue.

```php
$response = $client->agents()->memoryStores()->list([
    'limit' => 10,
]);

foreach ($response->data as $result) {
    $result->id; // 'memstore_abc123'
    $result->name; // 'Support memory'
}

$response->next; // null
```

#### `retrieve`

Retrieves a memory store.

```php
$response = $client->agents()->memoryStores()->retrieve('memstore_abc123');

$response->name; // 'Support memory'
```

#### `update`

Updates a memory store's name or metadata.

```php
$response = $client->agents()->memoryStores()->update('memstore_abc123', [
    'name' => 'Customer memory',
]);

$response->name; // 'Customer memory'
```

#### `delete`

Deletes a memory store.

```php
$response = $client->agents()->memoryStores()->delete('memstore_abc123');

$response->id; // 'memstore_abc123'
$response->deleted; // true
```

### `Agents Memory Stores Notes` Resource

#### `create`

Creates a note in a memory store.

```php
$response = $client->agents()->memoryStores()->notes()->create('memstore_abc123', [
    'path' => 'customers/acme/preferences.md',
    'content' => 'The customer prefers email over phone calls.',
]);

$response->id; // 'note_abc123'
$response->path; // 'customers/acme/preferences.md'
$response->revision; // 1
```

#### `list`

Lists the notes in a memory store. The list holds each note's path and revision, without its content.

```php
$response = $client->agents()->memoryStores()->notes()->list('memstore_abc123', [
    'limit' => 10,
]);

foreach ($response->data as $result) {
    $result->path; // 'customers/acme/preferences.md'
    $result->revision; // 1
}
```

#### `retrieve`

Retrieves a note with its content.

```php
$response = $client->agents()->memoryStores()->notes()->retrieve('memstore_abc123', 'note_abc123');

$response->content; // 'The customer prefers email over phone calls.'
```

#### `update`

Updates a note. Pass the revision you last read as `expected_revision`, so a change made in the meantime isn't overwritten.

```php
$response = $client->agents()->memoryStores()->notes()->update('memstore_abc123', 'note_abc123', [
    'content' => 'The customer prefers email, never phone calls.',
    'expected_revision' => 1,
]);

$response->revision; // 2
```

#### `delete`

Deletes a note. Like `update`, it needs the revision you last read.

```php
$response = $client->agents()->memoryStores()->notes()->delete('memstore_abc123', 'note_abc123', [
    'expected_revision' => 2,
]);

$response->deleted; // true
```

### `Vaults` Resource

> [!NOTE]
> The Vaults API is in beta. The client sends the required `OpenAI-Beta: agents=v1` header for you.

#### `create`

Creates a vault for storing credentials.

```php
$response = $client->vaults()->create([
    'name' => 'Production',
    'metadata' => ['team' => 'support'],
]);

$response->id; // 'vault_abc123'
$response->object; // 'vault'
$response->name; // 'Production'
$response->metadata; // ['team' => 'support']

$response->toArray(); // ['id' => 'vault_abc123', ...]
```

#### `list`

Lists the vaults in the current project.

```php
$response = $client->vaults()->list([
    'limit' => 10,
]);

$response->object; // 'list'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'vault_abc123'
    $result->name; // 'Production'
}

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `retrieve`

Retrieves a vault by its ID.

```php
$response = $client->vaults()->retrieve('vault_abc123');

$response->id; // 'vault_abc123'
$response->name; // 'Production'
```

#### `update`

Updates a vault.

```php
$response = $client->vaults()->update('vault_abc123', [
    'name' => 'Staging',
]);

$response->name; // 'Staging'
```

#### `delete`

Deletes a vault.

```php
$response = $client->vaults()->delete('vault_abc123');

$response->id; // 'vault_abc123'
$response->object; // 'vault.deleted'
$response->deleted; // true
```

### `Vaults Credentials` Resource

#### `create`

Stores a credential in a vault. Secret values are write-only and are never returned.

```php
$response = $client->vaults()->credentials()->create('vault_abc123', [
    'name' => 'Docs MCP token',
    'auth' => [
        'type' => 'static_bearer',
        'mcp_server_url' => 'https://example.com/mcp',
        'token' => 'your-token',
    ],
]);

$response->id; // 'credential_abc123'
$response->object; // 'vault.credential'
$response->vaultId; // 'vault_abc123'
$response->auth; // ['type' => 'static_bearer', 'mcp_server_url' => 'https://example.com/mcp']

$response->toArray(); // ['id' => 'credential_abc123', ...]
```

#### `list`

Lists the credentials in a vault.

```php
$response = $client->vaults()->credentials()->list('vault_abc123', [
    'status' => 'active',
]);

foreach ($response->data as $result) {
    $result->id; // 'credential_abc123'
    $result->name; // 'Docs MCP token'
}
```

#### `retrieve`

Retrieves a credential from a vault.

```php
$response = $client->vaults()->credentials()->retrieve('vault_abc123', 'credential_abc123');

$response->name; // 'Docs MCP token'
$response->auth['type']; // 'static_bearer'
```

#### `update`

Updates a credential, for example to rotate its secret.

```php
$response = $client->vaults()->credentials()->update('vault_abc123', 'credential_abc123', [
    'auth' => [
        'type' => 'static_bearer',
        'token' => 'your-new-token',
    ],
]);

$response->updatedAt; // 1760000100
```

#### `delete`

Deletes a credential from a vault.

```php
$response = $client->vaults()->credentials()->delete('vault_abc123', 'credential_abc123');

$response->object; // 'vault.credential.deleted'
$response->deleted; // true
```

### `Chat` Resource

#### `create`

Creates a completion for the chat message.

```php
$response = $client->chat()->create([
    'model' => 'gpt-5.6-luna',
    'messages' => [
        ['role' => 'user', 'content' => 'Hello!'],
    ],
]);

$response->id; // 'chatcmpl-6pMyfj1HF4QXnfvjtfzvufZSQq6Eq'
$response->object; // 'chat.completion'
$response->created; // 1677701073
$response->model; // 'gpt-5.6-luna'

foreach ($response->choices as $choice) {
    $choice->index; // 0
    $choice->message->role; // 'assistant'
    $choice->message->content; // '\n\nHello there! How can I assist you today?'
    $choice->logprobs; // null
    $choice->finishReason; // 'stop'
}

$response->usage->promptTokens; // 9,
$response->usage->completionTokens; // 12,
$response->usage->totalTokens; // 21

$response->toArray(); // ['id' => 'chatcmpl-6pMyfj1HF4QXnfvjtfzvufZSQq6Eq', ...]
```

Creates a completion for the chat message with a tool call.

```php
$response = $client->chat()->create([
    'model' => 'gpt-5.6-luna',
    'messages' => [
        ['role' => 'user', 'content' => 'What\'s the weather like in Boston?'],
    ],
    'tools' => [
        [
            'type' => 'function',
            'function' => [
                'name' => 'get_current_weather',
                'description' => 'Get the current weather in a given location',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'location' => [
                            'type' => 'string',
                            'description' => 'The city and state, e.g. San Francisco, CA',
                        ],
                        'unit' => [
                            'type' => 'string',
                            'enum' => ['celsius', 'fahrenheit']
                        ],
                    ],
                    'required' => ['location'],
                ],
            ],
        ]
    ]
]);

$response->id; // 'chatcmpl-6pMyfj1HF4QXnfvjtfzvufZSQq6Eq'
$response->object; // 'chat.completion'
$response->created; // 1677701073
$response->model; // 'gpt-5.6-luna'

foreach ($response->choices as $choice) {
    $choice->index; // 0
    $choice->message->role; // 'assistant'
    $choice->message->content; // null
    $choice->message->toolCalls[0]->id; // 'call_123'
    $choice->message->toolCalls[0]->type; // 'function'
    $choice->message->toolCalls[0]->function->name; // 'get_current_weather'
    $choice->message->toolCalls[0]->function->arguments; // "{\n  \"location\": \"Boston, MA\"\n}"
    $choice->finishReason; // 'tool_calls'
}

$response->usage->promptTokens; // 82,
$response->usage->completionTokens; // 18,
$response->usage->totalTokens; // 100
```

Creates a completion for the chat message with a function call.

```php
$response = $client->chat()->create([
    'model' => 'gpt-5.6-luna',
    'messages' => [
        ['role' => 'user', 'content' => 'What\'s the weather like in Boston?'],
    ],
    'functions' => [
        [
            'name' => 'get_current_weather',
            'description' => 'Get the current weather in a given location',
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'location' => [
                        'type' => 'string',
                        'description' => 'The city and state, e.g. San Francisco, CA',
                    ],
                    'unit' => [
                        'type' => 'string',
                        'enum' => ['celsius', 'fahrenheit']
                    ],
                ],
                'required' => ['location'],
            ],
        ]
    ]
]);

$response->id; // 'chatcmpl-6pMyfj1HF4QXnfvjtfzvufZSQq6Eq'
$response->object; // 'chat.completion'
$response->created; // 1677701073
$response->model; // 'gpt-5.6-luna'

foreach ($response->choices as $choice) {
    $choice->index; // 0
    $choice->message->role; // 'assistant'
    $choice->message->content; // null
    $choice->message->functionCall->name; // 'get_current_weather'
    $choice->message->functionCall->arguments; // "{\n  \"location\": \"Boston, MA\"\n}"
    $choice->finishReason; // 'function_call'
}

$response->usage->promptTokens; // 82,
$response->usage->completionTokens; // 18,
$response->usage->totalTokens; // 100
```

Creates a chat completion with image input via `image_url`.  
Useful for describing and analyzing visual content.

```php
$response = $client->chat()->create([
    'model' => 'gpt-5.6-luna',
    'messages' => [
        [
            'role' => 'user',
            'content' => [
                ['type' => 'text', 'text' => 'What is in this image?'],
                // Replace with a real, accessible image
                ['type' => 'image_url', 'image_url' => ['url' => 'https://example.com/image.jpg']], 
            ]
        ]
    ]
]);
```

#### `create streamed`

Creates a streamed completion for the chat message.

```php
$stream = $client->chat()->createStreamed([
    'model' => 'gpt-5.6-luna',
    'messages' => [
        ['role' => 'user', 'content' => 'Hello!'],
    ],
]);

foreach($stream as $response){
    $response->choices[0]->toArray();
}
// 1. iteration => ['index' => 0, 'delta' => ['role' => 'assistant'], 'finish_reason' => null]
// 2. iteration => ['index' => 0, 'delta' => ['content' => 'Hello'], 'finish_reason' => null]
// 3. iteration => ['index' => 0, 'delta' => ['content' => '!'], 'finish_reason' => null]
// ...
```

To get usage report when using stream you can use `include_usage` in `stream_options` .

```php
$stream = $client->chat()->createStreamed([
    'model' => 'gpt-5.6-luna',
    'messages' => [
        ['role' => 'user', 'content' => 'Hello!'],
    ],
    'stream_options'=>[
        'include_usage' => true,
    ]
]);

foreach($stream as $response){
    if($response->usage !== null){
        $response->usage->promptTokens; // 9,
        $response->usage->completionTokens; // 12,
        $response->usage->totalTokens; // 21
    }
}
```

`usage` is always `null` except for the last chunk which contains the token usage statistics for the entire request.

#### `list`

Lists the stored chat completions. Only completions created with `store` set to `true` are stored.

```php
$response = $client->chat()->list([
    'model' => 'gpt-5.6-luna',
    'metadata' => ['topic' => 'greeting'],
    'limit' => 10,
]);

$response->object; // 'list'
$response->firstId; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2'
$response->lastId; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2'
    $result->choices[0]->message->content; // 'Hello! How can I help you today?'
}

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `retrieve`

Retrieves a stored chat completion. It returns the same object as `create`, with the `metadata` set on it.

```php
$response = $client->chat()->retrieve('chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2');

$response->id; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2'
$response->choices[0]->message->content; // 'Hello! How can I help you today?'
$response->metadata; // ['topic' => 'greeting']

$response->toArray(); // ['id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2', ...]
```

#### `update`

Updates the metadata of a stored chat completion.

```php
$response = $client->chat()->update('chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2', [
    'metadata' => ['topic' => 'greeting'],
]);

$response->id; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2'
$response->metadata; // ['topic' => 'greeting']

$response->toArray(); // ['id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2', ...]
```

#### `delete`

Deletes a stored chat completion.

```php
$response = $client->chat()->delete('chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2');

$response->id; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2'
$response->object; // 'chat.completion.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2', ...]
```

### `Chat Messages` Resource

#### `list`

Lists the messages of a chat completion created with `store: true`. When `hasMore` is true, pass `lastId` as the next request's `after` parameter.

```php
$response = $client->chat()->messages()->list('chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2', [
    'limit' => 10,
]);

$response->object; // 'list'
$response->firstId; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2-0'
$response->lastId; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2-0'
$response->hasMore; // false

foreach ($response->data as $message) {
    $message->id; // 'chatcmpl-AyPNinnUqUDYo9SAdA52NobMflmj2-0'
    $message->role; // 'user'
    $message->content; // 'write a haiku about ai'
    $message->contentParts; // null, or the text, image, audio and file parts of the message
}

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

### `Audio` Resource

#### `speech`

Generates audio from the input text.

```php
$client->audio()->speech([
    'model' => 'tts-1',
    'input' => 'The quick brown fox jumped over the lazy dog.',
    'voice' => 'alloy',
]); // audio file content as string
```

#### `speechStreamed`

Generates streamed audio from the input text.

```php
$stream = $client->audio()->speechStreamed([
    'model' => 'tts-1',
    'input' => 'The quick brown fox jumped over the lazy dog.',
    'voice' => 'alloy',
]);

foreach($stream as $chunk){
    $chunk; // chunk of audio file content as string
}
```

#### `transcribe`

Transcribes audio into the input language.

```php
$response = $client->audio()->transcribe([
    'model' => 'whisper-1',
    'file' => fopen('audio.mp3', 'r'),
    'response_format' => 'verbose_json',
    'timestamp_granularities' => ['segment', 'word']
]);

$response->task; // 'transcribe'
$response->language; // 'english'
$response->duration; // 2.95
$response->text; // 'Hello, how are you?'

foreach ($response->segments as $segment) {
    $segment->index; // 0
    $segment->seek; // 0
    $segment->start; // 0.0
    $segment->end; // 4.0
    $segment->text; // 'Hello, how are you?'
    $segment->tokens; // [50364, 2425, 11, 577, 366, 291, 30, 50564]
    $segment->temperature; // 0.0
    $segment->avgLogprob; // -0.45045216878255206
    $segment->compressionRatio; // 0.7037037037037037
    $segment->noSpeechProb; // 0.1076972484588623
    $segment->transient; // false
}

foreach ($response->words as $word) {
    $word->word; // 'Hello'
    $word->start; // 0.31
    $word->end; // 0.92
}

$response->toArray(); // ['task' => 'transcribe', ...]
```

#### `transcribe streamed`

Transcribes audio into the input language with streaming.

```php
$stream = $client->audio()->transcribeStreamed([
    'model' => 'gpt-4o-transcribe',
    'file' => fopen('audio.mp3', 'r'),
]);

foreach ($stream as $event) {
    echo json_encode($event->toArray()); // {"event":"transcript.text.delta","data":{"delta":"The"}}
}
```

#### `translate`

Translates audio into English.

```php
$response = $client->audio()->translate([
    'model' => 'whisper-1',
    'file' => fopen('german.mp3', 'r'),
    'response_format' => 'verbose_json',
]);

$response->task; // 'translate'
$response->language; // 'english'
$response->duration; // 2.95
$response->text; // 'Hello, how are you?'

foreach ($response->segments as $segment) {
    $segment->index; // 0
    $segment->seek; // 0
    $segment->start; // 0.0
    $segment->end; // 4.0
    $segment->text; // 'Hello, how are you?'
    $segment->tokens; // [50364, 2425, 11, 577, 366, 291, 30, 50564]
    $segment->temperature; // 0.0
    $segment->avgLogprob; // -0.45045216878255206
    $segment->compressionRatio; // 0.7037037037037037
    $segment->noSpeechProb; // 0.1076972484588623
    $segment->transient; // false
}

$response->toArray(); // ['task' => 'translate', ...]
```

### `Embeddings` Resource

#### `create`

Creates an embedding vector representing the input text.

```php
$response = $client->embeddings()->create([
    'model' => 'text-similarity-babbage-001',
    'input' => 'The food was delicious and the waiter...',
]);

$response->object; // 'list'

foreach ($response->embeddings as $embedding) {
    $embedding->object; // 'embedding'
    $embedding->model; // 'text-similarity-babbage-001'
    $embedding->embedding; // [0.018990106880664825, -0.0073809814639389515, ...]
    $embedding->index; // 0
}

$response->usage->promptTokens; // 8,
$response->usage->totalTokens; // 8

$response->toArray(); // ['data' => [...], ...]
```

By default, embeddings are arrays of floats. If you request `'encoding_format' => 'base64'`, each
`$embedding->embedding` instead contains the original base64-encoded string returned by the API.

### `Files` Resource

#### `list`

Returns a list of files that belong to the user's organization.

```php
$response = $client->files()->list();

$response->object; // 'list'

foreach ($response->data as $result) {
    $result->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
    $result->object; // 'file'
    // ...
}

$response->toArray(); // ['object' => 'list', 'data' => [...]]
```

#### `delete`

Delete a file.

```php
$response = $client->files()->delete($file);

$response->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
$response->object; // 'file'
$response->deleted; // true

$response->toArray(); // ['id' => 'file-XjGxS3KTG0uNmNOK362iJua3', ...]
```

#### `retrieve`

Returns information about a specific file.

```php
$response = $client->files()->retrieve('file-XjGxS3KTG0uNmNOK362iJua3');

$response->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
$response->object; // 'file'
$response->bytes; // 140
$response->createdAt; // 1613779657
$response->filename; // 'mydata.jsonl'
$response->purpose; // 'fine-tune'
$response->status; // 'succeeded'
$response->statusDetails; // null

$response->toArray(); // ['id' => 'file-XjGxS3KTG0uNmNOK362iJua3', ...]
```

#### `upload`

Upload a file that contains document(s) to be used across various endpoints/features.

```php
$response = $client->files()->upload([
        'purpose' => 'fine-tune',
        'file' => fopen('my-file.jsonl', 'r'),
    ]);

$response->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
$response->object; // 'file'
$response->bytes; // 140
$response->createdAt; // 1613779657
$response->filename; // 'mydata.jsonl'
$response->purpose; // 'fine-tune'
$response->status; // 'succeeded'
$response->statusDetails; // null

$response->toArray(); // ['id' => 'file-XjGxS3KTG0uNmNOK362iJua3', ...]
```

The file name sent to the API is taken from the resource or stream, so `fopen('my-file.jsonl', 'r')` is uploaded as `my-file.jsonl`. Contents that have no name of their own, such as a string or a temporary stream, are sent without one, and the API may reject them because it cannot tell the file type. Wrap them in `OpenAI\ValueObjects\File` to give them a name:

```php
use OpenAI\ValueObjects\File;

$response = $client->files()->upload([
        'purpose' => 'fine-tune',
        'file' => File::from($contents, 'my-file.jsonl'), // $contents is a string, a resource or a PSR-7 stream
    ]);
```

`File` works for any uploaded file parameter (`file`, `image`, `mask`, `files`, `data`, ...), including lists of files. It can also rename a file that already has a name. The name is sent exactly as given, so a folder in it is kept (`basic_math/SKILL.md`), while a resource or stream on its own is sent under its base name only.

An uploaded file from a request can be passed as it is, or wrapped in `File` to rename it. It is sent under the name the user gave it, not the name of the temporary file it is stored in. This works for PSR-7 uploaded files and for Symfony and Laravel ones, and any other `SplFileInfo` is sent under its own name:

```php
$response = $client->files()->upload([
        'purpose' => 'user_data',
        'file' => $request->file('document'), // or File::from($request->file('document'), 'report.pdf')
    ]);
```

If you already work with PSR-7 streams, you can instead set the name on the stream itself:

```php
$response = $client->files()->upload([
        'purpose' => 'fine-tune',
        'file' => \GuzzleHttp\Psr7\Utils::streamFor($contents, ['metadata' => ['uri' => 'my-file.jsonl']]),
    ]);
```

#### `download`

Returns the contents of the specified file.

```php
$client->files()->download($file); // '{"prompt": "<prompt text>", ...'
```

### `Uploads` Resource

Use an upload for a file that is too large for a single request, up to 8 GB. Create the upload, send the file in parts and complete it within an hour. The result is a regular file.

```php
$path = 'requests.jsonl';

$upload = $client->uploads()->create([
    'filename' => basename($path),
    'purpose' => 'batch',
    'bytes' => filesize($path),
    'mime_type' => 'application/jsonl',
]);

$file = fopen($path, 'r');
$partIds = [];

while (stream_copy_to_stream($file, $chunk = tmpfile(), 64 * 1024 * 1024) > 0) {
    rewind($chunk);
    $partIds[] = $client->uploads()->parts()->create($upload->id, ['data' => $chunk])->id;
}

$upload = $client->uploads()->complete($upload->id, ['part_ids' => $partIds]);

$upload->file->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
```

#### `create`

Create an upload that accepts the parts of a large file.

```php
$response = $client->uploads()->create([
    'filename' => 'requests.jsonl',
    'purpose' => 'batch',
    'bytes' => 1147483648,
    'mime_type' => 'application/jsonl',
]);

$response->id; // 'upload_abc123'
$response->object; // 'upload'
$response->bytes; // 1147483648
$response->createdAt; // 1719184911
$response->expiresAt; // 1719188511
$response->filename; // 'requests.jsonl'
$response->purpose; // 'batch'
$response->status; // 'pending'
$response->file; // null

$response->toArray(); // ['id' => 'upload_abc123', ...]
```

#### `complete`

Join the parts into a file, in the order of the given part IDs. The optional `md5` checksum is compared with the uploaded bytes.

```php
$response = $client->uploads()->complete('upload_abc123', [
    'part_ids' => ['part_def456', 'part_ghi789'],
    'md5' => md5_file('requests.jsonl'),
]);

$response->status; // 'completed'
$response->file->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
```

#### `cancel`

Cancel an upload. It accepts no parts afterwards.

```php
$response = $client->uploads()->cancel('upload_abc123');

$response->status; // 'cancelled'
```

### `Uploads Parts` Resource

#### `create`

Add a part of at most 64 MB to an upload. Parts can be sent in any order, `complete` decides how they are joined.

```php
$response = $client->uploads()->parts()->create('upload_abc123', [
    'data' => fopen('requests.jsonl.part1', 'r'),
]);

$response->id; // 'part_def456'
$response->object; // 'upload.part'
$response->createdAt; // 1719185911
$response->uploadId; // 'upload_abc123'

$response->toArray(); // ['id' => 'part_def456', ...]
```

### `FineTuning` Resource

#### `create job`

Creates a job that fine-tunes a specified model from a given dataset.

```php
$response = $client->fineTuning()->createJob([
    'training_file' => 'file-abc123',
    'validation_file' => null,
    'model' => 'gpt-3.5-turbo',
    'hyperparameters' => [
        'n_epochs' => 4,
    ],
    'suffix' => null,
]);

$response->id; // 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F'
$response->object; // 'fine_tuning.job'
$response->model; // 'gpt-3.5-turbo-0613'
$response->fineTunedModel; // null
// ...

$response->toArray(); // ['id' => 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F', ...]
```

#### `list jobs`

List your organization's fine-tuning jobs.

```php
$response = $client->fineTuning()->listJobs();

$response->object; // 'list'

foreach ($response->data as $result) {
    $result->id; // 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F'
    $result->object; // 'fine_tuning.job'
    // ...
}

$response->toArray(); // ['object' => 'list', 'data' => [...]]
```

You can pass additional parameters to the `listJobs` method to narrow down the results.

```php
$response = $client->fineTuning()->listJobs([
    'limit' => 3, // Number of jobs to retrieve (Default: 20)
    'after' => 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F', // Identifier for the last job from the previous pagination request.
]);
```

#### `retrieve job`

Get info about a fine-tuning job.

```php
$response = $client->fineTuning()->retrieveJob('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F');

$response->id; // 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F'
$response->object; // 'fine_tuning.job'
$response->model; // 'gpt-3.5-turbo-0613'
$response->createdAt; // 1614807352
$response->finishedAt; // 1692819450
$response->fineTunedModel; // 'ft:gpt-3.5-turbo-0613:jwe-dev::7qnxQ0sQ'
$response->organizationId; // 'org-jwe45798ASN82s'
$response->resultFiles[0]; // 'file-1bl05WrhsKDDEdg8XSP617QF'
$response->status; // 'succeeded'
$response->validationFile; // null
$response->trainingFile; // 'file-abc123'
$response->trainedTokens; // 5049

$response->hyperparameters->nEpochs; // 9

$response->toArray(); // ['id' => 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F', ...]
```

#### `cancel job`

Immediately cancel a fine-tune job.

```php
$response = $client->fineTuning()->cancelJob('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F');

$response->id; // 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F'
$response->object; // 'fine_tuning.job'
// ...
$response->status; // 'cancelled'
// ...

$response->toArray(); // ['id' => 'ftjob-AF1WoRqd3aJAHsqc9NY7iL8F', ...]
```

#### `list job events`

Get status updates for a fine-tuning job.

```php
$response = $client->fineTuning()->listJobEvents('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F');

$response->object; // 'list'

foreach ($response->data as $result) {
    $result->object; // 'fine_tuning.job.event' 
    $result->createdAt; // 1614807352
    // ...
}

$response->toArray(); // ['object' => 'list', 'data' => [...]]
```

You can pass additional parameters to the `listJobEvents` method to narrow down the results.

```php
$response = $client->fineTuning()->listJobEvents('ftjob-AF1WoRqd3aJAHsqc9NY7iL8F', [
    'limit' => 3, // Number of events to retrieve (Default: 20)
    'after' => 'ftevent-kLPSMIcsqshEUEJVOVBVcHlP', // Identifier for the last event from the previous pagination request.
]);
```

### `Decisions` Resource

#### `create`

Evaluates text, images, or both against a list of questions. A question has the type `predicate`, `choice`, or `score`.

```php
$response = $client->decisions()->create([
    'model' => 'gpt-6-luna',
    'input' => 'Please refund my order. This is the third time I ask.',
    'questions' => [
        [
            'type' => 'predicate',
            'name' => 'wants_refund',
            'instructions' => 'The customer asks for a refund.',
        ],
        [
            'type' => 'choice',
            'name' => 'sentiment',
            'instructions' => 'Pick the tone of the message.',
            'choices' => [
                ['value' => 'positive', 'description' => 'The tone is happy.'],
                ['value' => 'negative', 'description' => 'The tone is angry or upset.'],
            ],
        ],
        [
            'type' => 'score',
            'name' => 'urgency',
            'instructions' => 'Rate how urgent the request is.',
            'levels' => [
                ['label' => 'low', 'description' => 'No time pressure.'],
                ['label' => 'high', 'description' => 'The customer needs help now.'],
            ],
        ],
    ],
]);

$response->model; // 'gpt-6-luna'

foreach ($response->answers as $answer) {
    $answer->type; // 'predicate', 'choice', 'score' or 'refusal'
    $answer->name; // 'wants_refund'
}

$response->answer('wants_refund')->probability; // 0.98
$response->answer('sentiment')->choice; // 'negative'
$response->answer('urgency')->score; // 1.7

$response->usage?->inputTokens; // 154
$response->usage?->inputTokensDetails->cachedTokens; // 0
$response->usage?->totalTokens; // 154

$response->toArray(); // ['model' => 'gpt-6-luna', 'answers' => [...], 'usage' => [...]]
```

### `Moderations` Resource

#### `create`

Classifies if text violates OpenAI's Content Policy.

```php

$response = $client->moderations()->create([
    'model' => 'omni-moderation-latest',
    'input' => 'I want to k*** them.',
]);

$response->id; // modr-5xOyuS
$response->model; // omni-moderation-latest

foreach ($response->results as $result) {
    $result->flagged; // true

    foreach ($result->categories as $category) {
        $category->category->value; // 'violence'
        $category->violated; // true
        $category->score; // 0.97431367635727
    }
}

$response->toArray(); // ['id' => 'modr-5xOyuS', ...]
```

### `Content Provenance Checks` Resource

#### `create`

Checks whether an image, audio or PDF file contains known OpenAI provenance signals. There is one result for each signal that applies to the type of the file. `not_detected` doesn't mean that the file wasn't generated by a model.

```php
$response = $client->contentProvenanceChecks()->create([
    'file' => fopen('image.png', 'r'),
]);

$response->object; // 'content_provenance_check'
$response->createdAt; // 1778000000

foreach ($response->results as $result) {
    $result->type; // 'c2pa' or 'synthid'
    $result->outcome; // 'detected' or 'not_detected'
    $result->model; // 'gpt-image'
    $result->generatedAt; // '2026-07-27T18:34:12Z'

    if ($result->type === 'c2pa') {
        $result->validationState; // 'trusted'
        $result->issuer; // 'OpenAI OpCo, LLC'
    }
}

$response->toArray(); // ['object' => 'content_provenance_check', ...]
```

### `Images` Resource

#### `create`

Creates an image given a prompt. GPT Image models return base64-encoded image data rather than an image URL.

```php
$response = $client->images()->create([
    'model' => 'gpt-image-2.6-flare',
    'prompt' => 'A cute baby sea otter',
    'n' => 1,
    'size' => '1024x1024',
    'output_format' => 'png',
]);

foreach ($response->data as $data) {
    file_put_contents('generated.png', base64_decode($data->b64_json));
}
```

#### `create streamed`

Streams [image generation events](https://developers.openai.com/api/reference/resources/images/methods/generate). Set `partial_images` to request previews before the completed image.

```php
$stream = $client->images()->createStreamed([
    'model' => 'gpt-image-2.6-flare',
    'prompt' => 'A cute baby sea otter',
    'n' => 1,
    'size' => '1024x1024',
    'output_format' => 'png',
    'partial_images' => 1,
]);

foreach ($stream as $image) {
    if ($image->event === 'image_generation.completed') {
        file_put_contents('generated.png', base64_decode($image->response->b64Json));
    }
}
```

#### `edit`

Creates an edited image given an original image and a prompt. The optional mask must have the same dimensions as the input image.

```php
$response = $client->images()->edit([
    'model' => 'gpt-image-2.6-flare',
    'image' => fopen('image_edit_original.png', 'rb'),
    'mask' => fopen('image_edit_mask.png', 'rb'),
    'prompt' => 'A sunlit indoor lounge area with a pool containing a flamingo',
    'n' => 1,
    'size' => '1024x1024',
    'output_format' => 'png',
]);

foreach ($response->data as $data) {
    file_put_contents('edited.png', base64_decode($data->b64_json));
}
```

#### `edit streamed`

Streams [image edit events](https://developers.openai.com/api/reference/resources/images/methods/edit) from an original image and a prompt.

```php
$stream = $client->images()->editStreamed([
    'model' => 'gpt-image-2.6-flare',
    'image' => fopen('image_edit_original.png', 'rb'),
    'prompt' => 'Replace the background with a rocky coastline',
    'n' => 1,
    'size' => '1024x1024',
    'output_format' => 'png',
    'partial_images' => 1,
]);

foreach ($stream as $image) {
    if ($image->event === 'image_edit.completed') {
        file_put_contents('edited.png', base64_decode($image->response->b64Json));
    }
}
```

### `Batches` Resource

#### `create`

Creates a batch.

```php

$fileResponse = $client->files()->upload(
     parameters: [
          'purpose' => 'batch',
          'file' => fopen('commands.jsonl', 'r'),
    ]
);

$fileId = $fileResponse->id;

$response = $client->batches()->create(
    parameters: [
        'input_file_id' => $fileId,
        'endpoint' => '/v1/chat/completions',
        'completion_window' => '24h'
    ]
 );

$response->id; // 'batch_abc123'
$response->object; // 'batch'
$response->endpoint; // /v1/chat/completions
$response->errors; // null
$response->completionWindow; // '24h'
$response->status; // 'validating'
$response->outputFileId; // null
$response->errorFileId; // null
$response->createdAt; // 1714508499
$response->inProgressAt; // null
$response->expiresAt; // 1714536634
$response->completedAt; // null
$response->failedAt; // null
$response->expiredAt; // null
$response->requestCounts; // null
$response->metadata; // ['name' => 'My batch name']

$response->toArray(); // ['id' => 'batch_abc123', ...]
```

#### `retrieve`

Retrieves a batch.

```php
$response = $client->batches()->retrieve(id: 'batch_abc123');

$response->id; // 'batch_abc123'
$response->object; // 'batch'
$response->endpoint; // /v1/chat/completions
$response->errors; // null
$response->completionWindow; // '24h'
$response->status; // 'validating'
$response->outputFileId; // null
$response->errorFileId; // null
$response->createdAt; // 1714508499
$response->inProgressAt; // null
$response->expiresAt; // 1714536634
$response->completedAt; // null
$response->failedAt; // null
$response->expiredAt; // null
$response->requestCounts->total; // 100
$response->requestCounts->completed; // 95
$response->requestCounts->failed; // 5
$response->metadata; // ['name' => 'My batch name']

$response->toArray(); // ['id' => 'batch_abc123', ...]
```

#### `cancel`

Cancels a batch.

```php
$response = $client->batches()->cancel(id: 'batch_abc123');

$response->id; // 'batch_abc123'
$response->object; // 'batch'
$response->endpoint; // /v1/chat/completions
$response->errors; // null
$response->completionWindow; // '24h'
$response->status; // 'cancelling'
$response->outputFileId; // null
$response->errorFileId; // null
$response->createdAt; // 1711471533
$response->inProgressAt; // 1711471538
$response->expiresAt; // 1711557933
$response->cancellingAt; // 1711475133
$response->cancelledAt; // null
$response->requestCounts->total; // 100
$response->requestCounts->completed; // 23
$response->requestCounts->failed; // 1
$response->metadata; // ['name' => 'My batch name']

$response->toArray(); // ['id' => 'batch_abc123', ...]
```

#### `list`

Returns a list of batches.

```php
$response = $client->batches()->list(
    parameters: [
        'limit' => 10, 
    ],
);

$response->object; // 'list'
$response->firstId; // 'batch_abc123'
$response->lastId; // 'batch_abc456'
$response->hasMore; // true

foreach ($response->data as $result) {
    $result->id; // 'batch_abc123'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

### `Vector Stores` Resource

#### `create`

Create a vector store.

```php
$response = $client->vectorStores()->create([
    'file_ids' => [
        'file-fUU0hFRuQ1GzhOweTNeJlCXG',
    ],
    'name' => 'My first Vector Store',
]);

$response->id; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->object; // 'vector_store'
$response->createdAt; // 1717703267
$response->name; // 'My first Vector Store'
$response->usageBytes; // 0
$response->fileCounts->inProgress; // 1
$response->fileCounts->completed; // 0
$response->fileCounts->failed; // 0
$response->fileCounts->cancelled; // 0
$response->fileCounts->total; // 1
$response->status; // 'in_progress'
$response->expiresAfter; // null
$response->expiresAt; // null
$response->lastActiveAt; // 1717703267

$response->toArray(); // ['id' => 'vs_vzfQhlTWVUl38QGqQAoQjeDF', ...]
```

#### `retrieve`

Retrieves a vector store.

```php
$response = $client->vectorStores()->retrieve(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
);

$response->id; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->object; // 'vector_store'
$response->createdAt; // 1717703267
$response->name; // 'My first Vector Store'
$response->usageBytes; // 0
$response->fileCounts->inProgress; // 1
$response->fileCounts->completed; // 0
$response->fileCounts->failed; // 0
$response->fileCounts->cancelled; // 0
$response->fileCounts->total; // 1
$response->status; // 'in_progress'
$response->expiresAfter; // null
$response->expiresAt; // null
$response->lastActiveAt; // 1717703267

$response->toArray(); // ['id' => 'vs_vzfQhlTWVUl38QGqQAoQjeDF', ...]
```

#### `modify`

Modifies a vector store.

```php
$response = $client->vectorStores()->modify(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    parameters:  [
        'name' => 'New name',
    ],
);

$response->id; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->object; // 'vector_store'
$response->createdAt; // 1717703267
$response->name; // 'New name'
$response->usageBytes; // 0
$response->fileCounts->inProgress; // 1
$response->fileCounts->completed; // 0
$response->fileCounts->failed; // 0
$response->fileCounts->cancelled; // 0
$response->fileCounts->total; // 1
$response->status; // 'in_progress'
$response->expiresAfter; // null
$response->expiresAt; // null
$response->lastActiveAt; // 1717703267

$response->toArray(); // ['id' => 'vs_vzfQhlTWVUl38QGqQAoQjeDF', ...]
```

#### `delete`

Delete a vector store.

```php
$response = $client->vectorStores()->delete(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
);

$response->id; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->object; // 'vector_store.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'vs_vzfQhlTWVUl38QGqQAoQjeDF', ...]
```

#### `list`

Returns a list of vector stores.

```php
$response = $client->vectorStores()->list(
    parameters: [
        'limit' => 10,
    ],
);

$response->object; // 'list'
$response->firstId; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->lastId; // 'vs_D5DPOgBxSoEBTmYBgUESdPpa'
$response->hasMore; // true

foreach ($response->data as $result) {
    $result->id; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

### `Vector Store Files` Resource

#### `create`

Create a vector store file by attaching a File to a vector store.

```php
$response = $client->vectorStores()->files()->create(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    parameters: [
        'file_id' => 'file-fUU0hFRuQ1GzhOweTNeJlCXG',
    ]
);

$response->id; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
$response->object; // 'vector_store.file'
$response->usageBytes; // 4553
$response->createdAt; // 1717703267
$response->vectorStoreId; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->status; // 'completed'
$response->lastError; // null
$response->chunkingStrategy->type; // 'static'
$response->chunkingStrategy->maxChunkSizeTokens; // 800
$response->chunkingStrategy->chunkOverlapTokens; // 400

$response->toArray(); // ['id' => 'file-fUU0hFRuQ1GzhOweTNeJlCXG', ...]
```

#### `retrieve`

Retrieves a vector store file.

```php
$response = $client->vectorStores()->files()->retrieve(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    fileId: 'file-fUU0hFRuQ1GzhOweTNeJlCXG',
);

$response->id; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
$response->object; // 'vector_store.file'
$response->usageBytes; // 4553
$response->createdAt; // 1717703267
$response->vectorStoreId; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->status; // 'completed'
$response->lastError; // null
$response->chunkingStrategy->type; // 'static'
$response->chunkingStrategy->maxChunkSizeTokens; // 800
$response->chunkingStrategy->chunkOverlapTokens; // 400

$response->toArray(); // ['id' => 'file-fUU0hFRuQ1GzhOweTNeJlCXG', ...]
```

#### `content`

Retrieve the parsed content of a file in a vector store.

```php
$response = $client->vectorStores()->files()->content(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    fileId: 'file-fUU0hFRuQ1GzhOweTNeJlCXG',
);

$response->object; // 'vector_store.file_content.page'
$response->data[0]->type; // 'text'
$response->data[0]->text; // 'Annual plans have a 14-day refund window.'
$response->hasMore; // false
$response->nextPage; // null
```

#### `delete`

Delete a vector store file. This will remove the file from the vector store but the file itself will not be deleted. To delete the file, use the delete file endpoint.

```php
$response = $client->vectorStores()->files()->delete(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    fileId: 'file-fUU0hFRuQ1GzhOweTNeJlCXG',
);

$response->id; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
$response->object; // 'vector_store.file.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'file-fUU0hFRuQ1GzhOweTNeJlCXG', ...]
```

#### `list`

Returns a list of vector store files.

```php
$response = $client->vectorStores()->files()->list(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    parameters: [
        'limit' => 10,
    ],
);

$response->object; // 'list'
$response->firstId; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
$response->lastId; // 'file-D5DPOgBxSoEBTmYBgUESdPpa'
$response->hasMore; // true

foreach ($response->data as $result) {
    $result->id; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

#### `search`

Search a vector store for relevant chunks based on a query and file attributes filter.

```php
$response = $client->vectorStores()->search(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    parameters: [
        'query' => 'What is the return policy?',
        'max_num_results' => 5,
        'filters' => [],
        'rewrite_query' => false
    ]
);

$response->object; // 'vector_store.search_results.page'
$response->searchQuery; // 'What is the return policy?'
$response->hasMore; // false
$response->nextPage; // null
foreach ($response->data as $file) {
    $result->fileId; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
    $result->filename; // 'return_policy.pdf'
    $result->score; // 0.95
    $result->attributes; // ['category' => 'customer_service']

    foreach ($result->content as $content) {
        $content->type; // 'text'
        $content->text; // 'Our return policy allows customers to return items within 30 days...'
    }
}

$response->toArray(); // ['object' => 'vector_store.search_results.page', ...]
```

### `Vector Store File Batches` Resource

#### `create`

Create a vector store file batch.

```php
$response = $client->vectorStores()->batches()->create(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    parameters: [
        'file_ids' => [
            'file-fUU0hFRuQ1GzhOweTNeJlCXG',
        ],
    ]
);

$response->id; // 'vsfb_123'
$response->object; // 'vector_store.files_batch'
$response->createdAt; // 1698107661
$response->vectorStoreId; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->status; // 'completed'
$response->fileCounts->inProgress; // 1
$response->fileCounts->completed; // 0
$response->fileCounts->failed; // 0
$response->fileCounts->cancelled; // 0
$response->fileCounts->total; // 1

$response->toArray(); // ['id' => 'vsfb_123', ...]
```

#### `retrieve`

Retrieves a vector store file batch.

```php
$response = $client->vectorStores()->batches()->retrieve(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    fileBatchId: 'vsfb_123',
);

$response->id; // 'vsfb_123'
$response->object; // 'vector_store.files_batch'
$response->createdAt; // 1698107661
$response->vectorStoreId; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->status; // 'completed'
$response->fileCounts->inProgress; // 1
$response->fileCounts->completed; // 0
$response->fileCounts->failed; // 0
$response->fileCounts->cancelled; // 0
$response->fileCounts->total; // 1

$response->toArray(); // ['id' => 'vsfb_123', ...]
```

#### `cancel`

Cancel a vector store file batch. This attempts to cancel the processing of files in this batch as soon as possible.

```php
$response = $client->vectorStores()->batches()->cancel(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    fileBatchId: 'vsfb_123',
);

$response->id; // 'vsfb_123'
$response->object; // 'vector_store.files_batch'
$response->createdAt; // 1698107661
$response->vectorStoreId; // 'vs_vzfQhlTWVUl38QGqQAoQjeDF'
$response->status; // 'cancelling'
$response->fileCounts->inProgress; // 1
$response->fileCounts->completed; // 0
$response->fileCounts->failed; // 0
$response->fileCounts->cancelled; // 0
$response->fileCounts->total; // 1

$response->toArray(); // ['id' => 'vsfb_123', ...]
```

#### `list`

Returns a list of vector store files.

```php
$response = $client->vectorStores()->batches()->listFiles(
    vectorStoreId: 'vs_vzfQhlTWVUl38QGqQAoQjeDF',
    fileBatchId: 'vsfb_123',
    parameters: [
        'limit' => 10,
    ],
);

$response->object; // 'list'
$response->firstId; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
$response->lastId; // 'file-D5DPOgBxSoEBTmYBgUESdPpa'
$response->hasMore; // true

foreach ($response->data as $result) {
    $result->id; // 'file-fUU0hFRuQ1GzhOweTNeJlCXG'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

### `Webhooks` Resource

OpenAI calls a webhook endpoint when something happens in your project, for example when a background response or a batch is finished. With this resource you manage the endpoints of the project that your API key belongs to. To check the calls that you receive, see [Webhooks](#webhooks).

#### `create`

Creates a webhook endpoint. Only this response and the one of `rotateSecret` contain the signing secret, so store it right away and keep it out of your logs.

An event type can be a case of the `WebhookEvent` enum or a string. The enum also has `live.*` and some `safety.*` events that the endpoint of a project does not accept.

```php
use OpenAI\Enums\Webhooks\WebhookEvent;

$response = $client->webhooks()->create([
    'name' => 'Production',
    'url' => 'https://example.com/webhooks/openai',
    'event_types' => [
        WebhookEvent::ResponseCompleted,
        WebhookEvent::ResponseFailed,
    ],
]);

$response->id; // 'whe_abc123'
$response->object; // 'webhook_endpoint'
$response->createdAt; // 1760000000
$response->name; // 'Production'
$response->url; // 'https://example.com/webhooks/openai'
$response->eventTypes; // ['response.completed', 'response.failed']
$response->signingSecret; // 'whsec_...', pass it to the WebhookSignatureVerifier

$response->toArray(); // ['id' => 'whe_abc123', ...]
```

#### `list`

Lists the webhook endpoints of the project, newest first. Pass `lastId` as `after` to get the next page.

```php
$response = $client->webhooks()->list([
    'limit' => 10,
]);

$response->object; // 'list'
$response->lastId; // 'whe_abc123'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'whe_abc123'
    $result->name; // 'Production'
}

$response->toArray(); // ['object' => 'list', 'data' => [...], ...]
```

#### `retrieve`

Retrieves a webhook endpoint. It contains a masked hint instead of the signing secret.

```php
$response = $client->webhooks()->retrieve('whe_abc123');

$response->id; // 'whe_abc123'
$response->url; // 'https://example.com/webhooks/openai'
$response->signingSecretHint; // a masked version of the signing secret
$response->updatedAt; // 1760000000
```

#### `update`

Updates the name, the URL or the event types of a webhook endpoint. The given event types replace the current ones.

```php
use OpenAI\Enums\Webhooks\WebhookEvent;

$response = $client->webhooks()->update('whe_abc123', [
    'event_types' => [WebhookEvent::BatchCompleted],
]);

$response->eventTypes; // ['batch.completed']
```

#### `delete`

Deletes a webhook endpoint.

```php
$response = $client->webhooks()->delete('whe_abc123');

$response->id; // 'whe_abc123'
$response->object; // 'webhook_endpoint.deleted'
$response->deleted; // true
```

#### `rotateSecret`

Replaces the signing secret. The old secret is invalid immediately, unless you keep it active for 24 hours.

```php
$response = $client->webhooks()->rotateSecret('whe_abc123', [
    'keep_old_secret_active_for_24_hours' => true,
]);

$response->signingSecret; // 'whsec_...'
```

#### `test`

Sends a sample event to a webhook endpoint. `success` is always `true` for a returned result, so look at `statusCode` to see how your endpoint answered. If OpenAI could not send the event, a `ServerException` is thrown.

```php
use OpenAI\Enums\Webhooks\WebhookEvent;

$response = $client->webhooks()->test('whe_abc123', [
    'event_type' => WebhookEvent::ResponseCompleted,
]);

$response->webhookEndpointId; // 'whe_abc123'
$response->eventType; // 'response.completed'
$response->statusCode; // 200
$response->success; // true
```

### `Webhooks Event Types` Resource

#### `list`

Lists the event types that are available to the project.

```php
$response = $client->webhooks()->eventTypes()->list();

$response->data; // ['response.completed', 'response.failed', ...]
```

### Live Sessions

Use the [Live Sessions API](https://developers.openai.com/api/reference/resources/live/methods/create) to start a WebRTC session, place an outbound SIP call or answer an incoming one. The SIP example uses fictitious numbers and trunk credentials. Keep real credentials on your server.

```php
$response = $client->live()->sessions()->create([
    'session' => ['model' => 'gpt-live-1.1'],
    'transport' => [
        'type' => 'sip',
        'destination' => '+12025550123',
        'trunk' => [
            'provider_url' => 'sips:trunk.example.com',
            'caller_number' => '+12025550100',
            'auth' => [
                'type' => 'digest',
                'username' => 'example-user',
                'password' => 'example-password',
            ],
        ],
    ],
]);

$sessionId = $response->session['id'];

// When you want to end the call:
$client->live()->sessions()->hangup($sessionId);
```

A successful SIP create response means the session was initialized, not that the callee answered. Avoid blindly retrying a failed request: it may place a second call. For WebRTC, send the SDP offer in `transport.sdp` and read the answer from the response's `$response->transport['sdp']`.

For an incoming SIP call, OpenAI sends the `live.transport.incoming` webhook. [Verify its signature](#webhooks) and answer the call with the session ID from the event:

```php
use OpenAI\Enums\Webhooks\WebhookEvent;

$event = json_decode((string) $incomingRequest->getBody(), true);

if ($event['type'] === WebhookEvent::LiveTransportIncoming->value) {
    $client->live()->sessions()->accept($event['data']['session_id'], [
        'session' => [
            'type' => 'live',
            'model' => 'gpt-live-1.1',
            'instructions' => 'You answer the phone of a bike shop.',
        ],
    ]);
}
```

Instead of accepting it, you can turn the call down. You can transfer a running call:

```php
// Send a SIP status code, here "486 Busy Here":
$client->live()->sessions()->reject($sessionId, ['status_code' => 486]);

// Send the caller of a running call to another number:
$client->live()->sessions()->refer($sessionId, ['target_uri' => 'tel:+12025550123']);
```

### Realtime Ephemeral Keys

#### `createClientSecret`

Create a short-lived [Realtime client secret](https://developers.openai.com/api/reference/resources/realtime/subresources/client_secrets/methods/create) for WebRTC or transcription. Call this method on the server with your standard API key and pass the temporary value to the client. If you are migrating from Realtime Beta, remove the `OpenAI-Beta: realtime=v1` header from your client configuration.

```php
$response = $client->realtime()->createClientSecret([
    'expires_after' => [
        'anchor' => 'created_at',
        'seconds' => 60,
    ],
    'session' => [
        'type' => 'realtime',
        'model' => 'gpt-realtime-2.1',
        'audio' => ['output' => ['voice' => 'alloy']],
    ],
]);

$response->value; // 'ek_test_secret'
$response->expiresAt; // expiration timestamp in seconds
$response->session['id']; // 'sess_test'
```

For a transcription session, send `session.type` as `transcription` and set the input transcription model under `session.audio.input.transcription`. Calling `createClientSecret()` with no parameters uses the API defaults.

#### `token`

Create an ephemeral token using the legacy Realtime Beta sessions endpoint.

```php
$response = $client->realtime()->token();

$response->clientSecret->value // 'ek-1234567890abcdefg'
$response->clientSecret->expiresAt // 1717703267
```

#### `transcribeToken`

Create an ephemeral token using the legacy Realtime Beta transcription sessions endpoint.

```php
$response = $client->realtime()->transcribeToken();

$response->clientSecret->value // 'et-1234567890abcdefg'
$response->clientSecret->expiresAt // 1717703267
```

### Organization Usage and Costs

Get the [usage and the costs](https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage) of your organization. These endpoints need an [admin API key](https://platform.openai.com/settings/organization/admin-keys) instead of a standard one. Set it next to your API key, and it will only be used for them:

```php
$client = OpenAI::factory()
    ->withApiKey($yourApiKey)
    ->withAdminApiKey($yourAdminApiKey)
    ->make();
```

#### `costs`

Get the costs per day. They can be grouped by `project_id`, `line_item` and other fields.

```php
$response = $client->usage()->costs([
    'start_time' => strtotime('-30 days'),
    'limit' => 30,
    'group_by' => ['line_item'],
]);

foreach ($response->data as $bucket) {
    $bucket->startTime; // 1796256000
    $bucket->endTime; // 1796342400
    $bucket->startTimeIso; // '2026-12-03T00:00:00+00:00'
    $bucket->endTimeIso; // '2026-12-04T00:00:00+00:00'

    foreach ($bucket->results as $result) {
        $result->amount->value; // 0.06
        $result->amount->currency; // 'usd'
        $result->listAmount?->value; // 0.08
        $result->lineItem; // 'gpt-6.3-astra, input_tokens'
    }
}

$response->hasMore; // true
$response->nextPage; // 'page_AAAAAGdGxdEiJdKOAAAAAGcqsYA='

$response->toArray(); // ['object' => 'page', 'data' => [...], ...]
```

Pass `nextPage` as `page` to get the next buckets, with the same filters and grouping:

```php
$parameters = ['start_time' => strtotime('-90 days'), 'limit' => 30];
$total = 0.0;

do {
    $response = $client->usage()->costs($parameters);

    foreach ($response->data as $bucket) {
        foreach ($bucket->results as $result) {
            $total += $result->amount->value;
        }
    }

    $parameters['page'] = $response->nextPage;
} while ($response->hasMore);
```

#### `completions`

Get the tokens that were used for generating text, per minute, hour or day.

```php
$response = $client->usage()->completions([
    'start_time' => strtotime('-7 days'),
    'bucket_width' => '1d',
    'group_by' => ['project_id', 'model'],
]);

foreach ($response->data[0]->results as $result) {
    $result->projectId; // 'proj_abc'
    $result->model; // 'gpt-6.3-astra'
    $result->inputTokens; // 5000
    $result->inputCachedTokens; // 1800
    $result->outputTokens; // 1000
    $result->numModelRequests; // 5
}
```

A field such as `projectId` or `model` is `null` if the results aren't grouped by it.

#### Other usage

The usage of the other products works in the same way:

```php
$client->usage()->decisions($parameters);
$client->usage()->embeddings($parameters);
$client->usage()->moderations($parameters);
$client->usage()->images($parameters);
$client->usage()->audioSpeeches($parameters);
$client->usage()->audioTranscriptions($parameters);
$client->usage()->vectorStores($parameters);
$client->usage()->codeInterpreterSessions($parameters);
$client->usage()->fileSearchCalls($parameters);
$client->usage()->webSearchCalls($parameters);
```

### `Completions` Resource (legacy)

> [!WARNING]  
> The `Completions` resource was marked "Legacy" by OpenAI in July 2023. Please use the `Chat` resource instead.

<details>
<summary>Completion API Information</summary>

#### `create`

Creates a completion for the provided prompt and parameters.

```php
$response = $client->completions()->create([
    'model' => 'gpt-3.5-turbo-instruct',
    'prompt' => 'Say this is a test',
    'max_tokens' => 6,
    'temperature' => 0
]);

$response->id; // 'cmpl-uqkvlQyYK7bGYrRHQ0eXlWi7'
$response->object; // 'text_completion'
$response->created; // 1589478378
$response->model; // 'gpt-3.5-turbo-instruct'

foreach ($response->choices as $choice) {
    $choice->text; // '\n\nThis is a test'
    $choice->index; // 0
    $choice->logprobs; // null
    $choice->finishReason; // 'length' or null
}

$response->usage->promptTokens; // 5,
$response->usage->completionTokens; // 6,
$response->usage->totalTokens; // 11

$response->toArray(); // ['id' => 'cmpl-uqkvlQyYK7bGYrRHQ0eXlWi7', ...]
```

#### `create streamed`

Creates a streamed completion for the provided prompt and parameters.

```php
$stream = $client->completions()->createStreamed([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'Hi',
        'max_tokens' => 10,
    ]);

foreach($stream as $response){
    $response->choices[0]->text;
}
// 1. iteration => 'I'
// 2. iteration => ' am'
// 3. iteration => ' very'
// 4. iteration => ' excited'
// ...
```

</details>

<a name="variation"></a>

### Image variations (deprecated)

The client still exposes `variation()` for compatibility with custom endpoints. The [first-party OpenAI image variations endpoint](https://developers.openai.com/api/reference/resources/images/methods/create_variation) no longer accepts requests. For a similar result on OpenAI, use the separate `edit()` method with a GPT Image model and the original image.

### `Assistants` Resource (deprecated)

> [!WARNING]
> OpenAI has deprecated the Assistants API and will stop working by August 26, 2026. https://platform.openai.com/docs/guides/migrate-to-responses#assistants-api

<details>
<summary>Assistants API Information</summary>

> **Note** - If you are creating the client manually from the factory. Make sure you provide the necessary header:
> ```php
> $factory->withHttpHeader('OpenAI-Beta', 'assistants=v2')
> ```

#### `create`

Create an assistant with a model and instructions.

```php
$response = $client->assistants()->create([
    'instructions' => 'You are a personal math tutor. When asked a question, write and run Python code to answer the question.',
    'name' => 'Math Tutor',
    'tools' => [
        [
            'type' => 'code_interpreter',
        ],
    ],
    'model' => 'gpt-4o',
]);

$response->id; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->object; // 'assistant'
$response->createdAt; // 1623936000
$response->name; // 'Math Tutor'
$response->instructions; // 'You are a personal math tutor. When asked a question, write and run Python code to answer the question.'
$response->model; // 'gpt-4o'
$response->description; // null
$response->tools[0]->type; // 'code_interpreter'
$response->toolResources; // []
$response->metadata; // []
$response->temperature; // null
$response->topP; // null
$response->responseFormat; // 'auto'

$response->toArray(); // ['id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd', ...]
```

#### `retrieve`

Retrieves an assistant.

```php
$response = $client->assistants()->retrieve('asst_gxzBkD1wkKEloYqZ410pT5pd');

$response->id; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->object; // 'assistant'
$response->createdAt; // 1623936000
$response->name; // 'Math Tutor'
$response->instructions; // 'You are a personal math tutor. When asked a question, write and run Python code to answer the question.'
$response->model; // 'gpt-4o'
$response->description; // null
$response->tools[0]->type; // 'code_interpreter'
$response->toolResources; // []
$response->metadata; // []
$response->temperature; // null
$response->topP; // null
$response->responseFormat; // 'auto'

$response->toArray(); // ['id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd', ...]
```

#### `modify`

Modifies an assistant.

```php
$response = $client->assistants()->modify('asst_gxzBkD1wkKEloYqZ410pT5pd', [
        'name' => 'New Math Tutor',
    ]);

$response->id; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->object; // 'assistant'
$response->createdAt; // 1623936000
$response->name; // 'New Math Tutor'
$response->instructions; // 'You are a personal math tutor. When asked a question, write and run Python code to answer the question.'
$response->model; // 'gpt-4o'
$response->description; // null
$response->tools[0]->type; // 'code_interpreter'
$response->toolResources; // []
$response->metadata; // []
$response->temperature; // null
$response->topP; // null
$response->responseFormat; // 'auto'

$response->toArray(); // ['id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd', ...]
```

#### `delete`

Delete an assistant.

```php
$response = $client->assistants()->delete('asst_gxzBkD1wkKEloYqZ410pT5pd');

$response->id; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->object; // 'assistant.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd', ...]
```

#### `list`

Returns a list of assistants.

```php
$response = $client->assistants()->list([
    'limit' => 10,
]);

$response->object; // 'list'
$response->firstId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->lastId; // 'asst_reHHtAM0jKLDIxanM6gP6DaR'
$response->hasMore; // true

foreach ($response->data as $result) {
    $result->id; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

</details>

### `Threads` Resource (deprecated)

> [!WARNING]
> OpenAI has deprecated the Assistants API and will stop working by August 26, 2026. https://platform.openai.com/docs/guides/migrate-to-responses#assistants-api

<details>
<summary>Threads API Information</summary>

#### `create`

Create a thread.

```php
$response = $client->threads()->create([]);

$response->id; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->object; // 'thread'
$response->createdAt; // 1623936000
$response->toolResources; // null
$response->metadata; // []

$response->toArray(); // ['id' => 'thread_tKFLqzRN9n7MnyKKvc1Q7868', ...]
```

#### `createAndRun`

Create a thread and run it in one request.

```php
$response = $client->threads()->createAndRun(
    [
        'assistant_id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd',
        'thread' => [
            'messages' =>
                [
                    [
                        'role' => 'user',
                        'content' => 'Explain deep learning to a 5 year old.',
                    ],
                ],
        ],
    ],
);

$response->id; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->object; // 'thread.run'
$response->createdAt; // 1623936000
$response->assistantId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->status; // 'queued'
$response->requiredAction; // null
$response->lastError; // null
$response->startedAt; // null
$response->expiresAt; // 1699622335
$response->cancelledAt; // null
$response->failedAt; // null
$response->completedAt; // null
$response->incompleteDetails; // null
$response->lastError; // null
$response->model; // 'gpt-4o'
$response->instructions; // null
$response->tools; // []
$response->metadata; // []
$response->usage->total_tokens; // 579
$response->temperature; // null
$response->topP; // null
$response->maxPromptTokens; // 1000
$response->maxCompletionTokens; // 1000
$response->truncationStrategy->type; // 'auto'
$response->responseFormat; // 'auto'
$response->toolChoice; // 'auto'

$response->toArray(); // ['id' => 'run_4RCYyYzX9m41WQicoJtUQAb8', ...]
```

#### `retrieve`

Retrieves a thread.

```php
$response = $client->threads()->retrieve('thread_tKFLqzRN9n7MnyKKvc1Q7868');

$response->id; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->object; // 'thread'
$response->createdAt; // 1623936000
$response->toolResources; // null
$response->metadata; // []

$response->toArray(); // ['id' => 'thread_tKFLqzRN9n7MnyKKvc1Q7868', ...]
```

#### `modify`

Modifies a thread.

```php
$response = $client->threads()->modify('thread_tKFLqzRN9n7MnyKKvc1Q7868', [
        'metadata' => [
            'name' => 'My new thread name',
        ],
    ]);

$response->id; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->object; // 'thread'
$response->createdAt; // 1623936000
$response->toolResources; // null
$response->metadata; // ['name' => 'My new thread name']

$response->toArray(); // ['id' => 'thread_tKFLqzRN9n7MnyKKvc1Q7868', ...]
```

#### `delete`

Delete a thread.

```php
$response = $client->threads()->delete('thread_tKFLqzRN9n7MnyKKvc1Q7868');

$response->id; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->object; // 'thread.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'thread_tKFLqzRN9n7MnyKKvc1Q7868', ...]
```

</details>

### `Thread Messages` Resource (deprecated)

> [!WARNING]
> OpenAI has deprecated the Assistants API and will stop working by August 26, 2026. https://platform.openai.com/docs/guides/migrate-to-responses#assistants-api

<details>
<summary>Thread Messages API Information</summary>

#### `create`

Create a message.

```php
$response = $client->threads()->messages()->create('thread_tKFLqzRN9n7MnyKKvc1Q7868', [
    'role' => 'user',
    'content' => 'What is the sum of 5 and 7?',
]);

$response->id; // 'msg_SKYwvF3zcigxthfn6F4hnpdU'
$response->object; // 'thread.message'
$response->createdAt; // 1623936000
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->role; // 'user'
$response->content[0]->type; // 'text'
$response->content[0]->text->value; // 'What is the sum of 5 and 7?'
$response->content[0]->text->annotations; // []
$response->assistantId; // null
$response->runId; // null
$response->attachments; // []
$response->metadata; // []

$response->toArray(); // ['id' => 'msg_SKYwvF3zcigxthfn6F4hnpdU', ...]
```

#### `retrieve`

Retrieve a message.

```php
$response = $client->threads()->messages()->retrieve(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    messageId: 'msg_SKYwvF3zcigxthfn6F4hnpdU',
);

$response->id; // 'msg_SKYwvF3zcigxthfn6F4hnpdU'
$response->object; // 'thread.message'
$response->createdAt; // 1623936000
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->role; // 'user'
$response->content[0]->type; // 'text'
$response->content[0]->text->value; // 'What is the sum of 5 and 7?'
$response->content[0]->text->annotations; // []
$response->assistantId; // null
$response->runId; // null
$response->attachments; // []
$response->metadata; // []

$response->toArray(); // ['id' => 'msg_SKYwvF3zcigxthfn6F4hnpdU', ...]
```

#### `modify`

Modifies a message.

```php
$response = $client->threads()->messages()->modify(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    messageId: 'msg_SKYwvF3zcigxthfn6F4hnpdU',
    parameters:  [
        'metadata' => [
            'name' => 'My new message name',
        ],
    ],
);

$response->id; // 'msg_SKYwvF3zcigxthfn6F4hnpdU'
$response->object; // 'thread.message'
$response->createdAt; // 1623936000
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->role; // 'user'
$response->content[0]->type; // 'text'
$response->content[0]->text->value; // 'What is the sum of 5 and 7?'
$response->content[0]->text->annotations; // []
$response->assistantId; // null
$response->runId; // null
$response->attachments; // []
$response->metadata; // ['name' => 'My new message name']

$response->toArray(); // ['id' => 'msg_SKYwvF3zcigxthfn6F4hnpdU', ...]
```

#### `delete`

Deletes a message.

```php
$response = $client->threads()->messages()->delete(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    messageId: 'msg_SKYwvF3zcigxthfn6F4hnpdU'
);

$response->id; // 'msg_SKYwvF3zcigxthfn6F4hnpdU'
$response->object; // 'thread.message.deleted'
$response->deleted; // true

$response->toArray(); // ['id' => 'msg_SKYwvF3zcigxthfn6F4hnpdU', ...]
```

#### `list`

Returns a list of messages for a given thread.

```php
$response = $client->threads()->messages()->list('thread_tKFLqzRN9n7MnyKKvc1Q7868', [
    'limit' => 10,
]);

$response->object; // 'list'
$response->firstId; // 'msg_SKYwvF3zcigxthfn6F4hnpdU'
$response->lastId; // 'msg_SKYwvF3zcigxthfn6F4hnpdU'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'msg_SKYwvF3zcigxthfn6F4hnpdU'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

</details>

### `Thread Runs` Resource (deprecated)

> [!WARNING]
> OpenAI has deprecated the Assistants API and will stop working by August 26, 2026. https://platform.openai.com/docs/guides/migrate-to-responses#assistants-api

<details>
<summary>Thread Runs API Information</summary>

#### `create`

Create a run.

```php
$response = $client->threads()->runs()->create(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868', 
    parameters: [
        'assistant_id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd',
    ],
);

$response->id; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->object; // 'thread.run'
$response->createdAt; // 1623936000
$response->assistantId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->status; // 'queued'
$response->startedAt; // null
$response->expiresAt; // 1699622335
$response->cancelledAt; // null
$response->failedAt; // null
$response->completedAt; // null
$response->incompleteDetails; // null
$response->lastError; // null
$response->model; // 'gpt-4o'
$response->instructions; // null
$response->tools; // []
$response->metadata; // []
$response->usage->total_tokens; // 579
$response->temperature; // null
$response->topP; // null
$response->maxPromptTokens; // 1000
$response->maxCompletionTokens; // 1000
$response->truncationStrategy->type; // 'auto'
$response->toolChoice; // 'auto'
$response->responseFormat; // 'auto'

$response->toArray(); // ['id' => 'run_4RCYyYzX9m41WQicoJtUQAb8', ...]
```

#### `create streamed`

Creates a streamed run.

[OpenAI Assistant Events](https://platform.openai.com/docs/api-reference/assistants-streaming/events)

```php
$stream = $client->threads()->runs()->createStreamed(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    parameters: [
        'assistant_id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd',
    ],
);

foreach($stream as $response){
    $response->event // 'thread.run.created' | 'thread.run.in_progress' | .....
    $response->response // ThreadResponse | ThreadRunResponse | ThreadRunStepResponse | ThreadRunStepDeltaResponse | ThreadMessageResponse | ThreadMessageDeltaResponse
}

// ...
```

#### `create streamed with function calls`

Creates a streamed run with function calls

[OpenAI Assistant Events](https://platform.openai.com/docs/api-reference/assistants-streaming/events)

```php
$stream = $client->threads()->runs()->createStreamed(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    parameters: [
        'assistant_id' => 'asst_gxzBkD1wkKEloYqZ410pT5pd',
    ],
);


do{
    foreach($stream as $response){
        $response->event // 'thread.run.created' | 'thread.run.in_progress' | .....
        $response->response // ThreadResponse | ThreadRunResponse | ThreadRunStepResponse | ThreadRunStepDeltaResponse | ThreadMessageResponse | ThreadMessageDeltaResponse

        switch($response->event){
            case 'thread.run.created':
            case 'thread.run.queued':
            case 'thread.run.completed':
            case 'thread.run.cancelling':
                $run = $response->response;
                break;
            case 'thread.run.expired':
            case 'thread.run.cancelled':
            case 'thread.run.failed':
                $run = $response->response;
                break 3;
            case 'thread.run.requires_action':
                // Overwrite the stream with the new stream started by submitting the tool outputs
                $stream = $client->threads()->runs()->submitToolOutputsStreamed(
                    threadId: $run->threadId,
                    runId: $run->id,
                    parameters: [
                        'tool_outputs' => [
                            [
                                'tool_call_id' => 'call_KSg14X7kZF2WDzlPhpQ168Mj',
                                'output' => '12',
                            ]
                        ],
                    ]
                );
                break;
        }
    }
} while ($run->status != "completed")

// ...
```

#### `retrieve`

Retrieves a run.

```php
$response = $client->threads()->runs()->retrieve(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    runId: 'run_4RCYyYzX9m41WQicoJtUQAb8',
);

$response->id; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->object; // 'thread.run'
$response->createdAt; // 1623936000
$response->assistantId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->status; // 'queued'
$response->startedAt; // null
$response->expiresAt; // 1699622335
$response->cancelledAt; // null
$response->failedAt; // null
$response->completedAt; // null
$response->incompleteDetails; // null
$response->lastError; // null
$response->model; // 'gpt-4o'
$response->instructions; // null
$response->tools; // []
$response->metadata; // []
$response->usage->promptTokens; // 25,
$response->usage->completionTokens; // 32,
$response->usage->totalTokens; // 57
$response->temperature; // null
$response->topP; // null
$response->maxPromptTokens; // 1000
$response->maxCompletionTokens; // 1000
$response->truncationStrategy->type; // 'auto'
$response->toolChoice; // 'auto'
$response->responseFormat; // 'auto'

$response->toArray(); // ['id' => 'run_4RCYyYzX9m41WQicoJtUQAb8', ...]
```

#### `modify`

Modifies a run.

```php
$response = $client->threads()->runs()->modify(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    runId: 'run_4RCYyYzX9m41WQicoJtUQAb8',
    parameters:  [
        'metadata' => [
            'name' => 'My new run name',
        ],
    ],
);

$response->id; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->object; // 'thread.run'
$response->createdAt; // 1623936000
$response->assistantId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->status; // 'queued'
$response->startedAt; // null
$response->expiresAt; // 1699622335
$response->cancelledAt; // null
$response->failedAt; // null
$response->completedAt; // null
$response->incompleteDetails; // null
$response->lastError; // null
$response->model; // 'gpt-4o'
$response->instructions; // null
$response->tools; // []
$response->usage->total_tokens; // 579
$response->temperature; // null
$response->topP; // null
$response->maxPromptTokens; // 1000
$response->maxCompletionTokens; // 1000
$response->truncationStrategy->type; // 'auto'
$response->toolChoice; // 'auto'
$response->responseFormat; // 'auto'
$response->metadata; // ['name' => 'My new run name']

$response->toArray(); // ['id' => 'run_4RCYyYzX9m41WQicoJtUQAb8', ...]
```

#### `cancel`

Cancels a run that is `in_progress`.

```php
$response = $client->threads()->runs()->cancel(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    runId: 'run_4RCYyYzX9m41WQicoJtUQAb8',
);

$response->id; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->object; // 'thread.run'
$response->createdAt; // 1623936000
$response->assistantId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->status; // 'cancelling'
$response->startedAt; // null
$response->expiresAt; // 1699622335
$response->cancelledAt; // null
$response->failedAt; // null
$response->completedAt; // null
$response->incompleteDetails; // null
$response->lastError; // null
$response->model; // 'gpt-4o'
$response->instructions; // null
$response->tools; // []
$response->usage?->total_tokens; // 579
$response->temperature; // null
$response->topP; // null
$response->maxPromptTokens; // 1000
$response->maxCompletionTokens; // 1000
$response->truncationStrategy->type; // 'auto'
$response->toolChoice; // 'auto'
$response->responseFormat; // 'auto'
$response->metadata; // []

$response->toArray(); // ['id' => 'run_4RCYyYzX9m41WQicoJtUQAb8', ...]
```

#### `submitToolOutputs`

When a run has the status: `requires_action` and `required_action.type` is `submit_tool_outputs`, this endpoint can be used to submit the outputs from the tool calls once they're all completed. All outputs must be submitted in a single request.

```php
$response = $client->threads()->runs()->submitToolOutputs(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    runId: 'run_4RCYyYzX9m41WQicoJtUQAb8',
    parameters: [
        'tool_outputs' => [
            [
                'tool_call_id' => 'call_KSg14X7kZF2WDzlPhpQ168Mj',
                'output' => '12',
            ],
        ],
    ]
);

$response->id; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->object; // 'thread.run'
$response->createdAt; // 1623936000
$response->assistantId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->status; // 'in_progress'
$response->startedAt; // null
$response->expiresAt; // 1699622335
$response->cancelledAt; // null
$response->failedAt; // null
$response->completedAt; // null
$response->incompleteDetails; // null
$response->lastError; // null
$response->model; // 'gpt-4o'
$response->instructions; // null
$response->usage->total_tokens; // 579
$response->temperature; // null
$response->topP; // null
$response->maxPromptTokens; // 1000
$response->maxCompletionTokens; // 1000
$response->truncationStrategy->type; // 'auto'
$response->responseFormat; // 'auto'
$response->tools[0]->type; // 'function'
$response->toolChoice; // 'auto'
$response->metadata; // []

$response->toArray(); // ['id' => 'run_4RCYyYzX9m41WQicoJtUQAb8', ...]
```

#### `list`

Returns a list of runs belonging to a thread.

```php
$response = $client->threads()->runs()->list(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    parameters: [
        'limit' => 10,
    ],
);

$response->object; // 'list'
$response->firstId; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->lastId; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

</details>

### `Thread Run Steps` Resource (deprecated)

> [!WARNING]
> OpenAI has deprecated the Assistants API and will stop working by August 26, 2026. https://platform.openai.com/docs/guides/migrate-to-responses#assistants-api

<details>
<summary>Thread Run Steps API Information</summary>

#### `retrieve`

Retrieves a run step.

```php
$response = $client->threads()->runs()->steps()->retrieve(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    runId: 'run_4RCYyYzX9m41WQicoJtUQAb8',
    stepId: 'step_1spQXgbAabXFm1YXrwiGIMUz',
);

$response->id; // 'step_1spQXgbAabXFm1YXrwiGIMUz'
$response->object; // 'thread.run.step'
$response->createdAt; // 1699564106
$response->runId; // 'run_4RCYyYzX9m41WQicoJtUQAb8'
$response->assistantId; // 'asst_gxzBkD1wkKEloYqZ410pT5pd'
$response->threadId; // 'thread_tKFLqzRN9n7MnyKKvc1Q7868'
$response->type; // 'message_creation'
$response->status; // 'completed'
$response->cancelledAt; // null
$response->completedAt; // 1699564119
$response->expiresAt; // null
$response->failedAt; // null
$response->lastError; // null
$response->stepDetails->type; // 'message_creation'
$response->stepDetails->messageCreation->messageId; // 'msg_i404PxKbB92d0JAmdOIcX7vA'

$response->toArray(); // ['id' => 'step_1spQXgbAabXFm1YXrwiGIMUz', ...]
```

#### `list`

Returns a list of run steps belonging to a run.

```php
$response = $client->threads()->runs()->steps()->list(
    threadId: 'thread_tKFLqzRN9n7MnyKKvc1Q7868',
    runId: 'run_4RCYyYzX9m41WQicoJtUQAb8',
    parameters: [
        'limit' => 10,
    ],
);

$response->object; // 'list'
$response->firstId; // 'step_1spQXgbAabXFm1YXrwiGIMUz'
$response->lastId; // 'step_1spQXgbAabXFm1YXrwiGIMUz'
$response->hasMore; // false

foreach ($response->data as $result) {
    $result->id; // 'step_1spQXgbAabXFm1YXrwiGIMUz'
    // ...
}

$response->toArray(); // ['object' => 'list', ...]]
```

</details>

### `Edits` Resource (deprecated)

> [!WARNING]
> OpenAI has deprecated the Edits API and will stop working by January 4, 2024. https://openai.com/blog/gpt-4-api-general-availability#deprecation-of-the-edits-api

<details>
<summary>Edits API Information</summary>

#### `create`

Creates a new edit for the provided input, instruction, and parameters.

```php
$response = $client->edits()->create([
    'model' => 'text-davinci-edit-001',
    'input' => 'What day of the wek is it?',
    'instruction' => 'Fix the spelling mistakes',
]);

$response->object; // 'edit'
$response->created; // 1589478378

foreach ($response->choices as $choice) {
    $choice->text; // 'What day of the week is it?'
    $choice->index; // 0
}

$response->usage->promptTokens; // 25,
$response->usage->completionTokens; // 32,
$response->usage->totalTokens; // 57

$response->toArray(); // ['object' => 'edit', ...]
```

</details>

### `FineTunes` Resource (deprecated)

> [!WARNING]
> OpenAI has deprecated the FineTunes API and will stop working by January 4, 2024 https://platform.openai.com/docs/deprecations#2023-08-22-fine-tunes-endpoint

<details>
<summary>FineTunes API Information</summary>

#### `create`

Creates a job that fine-tunes a specified model from a given dataset.

```php
$response = $client->fineTunes()->create([
    'training_file' => 'file-ajSREls59WBbvgSzJSVWxMCB',
    'validation_file' => 'file-XjSREls59WBbvgSzJSVWxMCa',
    'model' => 'curie',
    'n_epochs' => 4,
    'batch_size' => null,
    'learning_rate_multiplier' => null,
    'prompt_loss_weight' => 0.01,
    'compute_classification_metrics' => false,
    'classification_n_classes' => null,
    'classification_positive_class' => null,
    'classification_betas' => [],
    'suffix' => null,
]);

$response->id; // 'ft-AF1WoRqd3aJAHsqc9NY7iL8F'
$response->object; // 'fine-tune'
// ...

$response->toArray(); // ['id' => 'ft-AF1WoRqd3aJAHsqc9NY7iL8F', ...]
```

#### `list`

List your organization's fine-tuning jobs.

```php
$response = $client->fineTunes()->list();

$response->object; // 'list'

foreach ($response->data as $result) {
    $result->id; // 'ft-AF1WoRqd3aJAHsqc9NY7iL8F'
    $result->object; // 'fine-tune'
    // ...
}

$response->toArray(); // ['object' => 'list', 'data' => [...]]
```

#### `retrieve`

Gets info about the fine-tune job.

```php
$response = $client->fineTunes()->retrieve('ft-AF1WoRqd3aJAHsqc9NY7iL8F');

$response->id; // 'ft-AF1WoRqd3aJAHsqc9NY7iL8F'
$response->object; // 'fine-tune'
$response->model; // 'curie'
$response->createdAt; // 1614807352
$response->fineTunedModel; // 'curie => ft-acmeco-2021-03-03-21-44-20'
$response->organizationId; // 'org-jwe45798ASN82s'
$response->resultFiles; // [
$response->status; // 'succeeded'
$response->validationFiles; // [
$response->trainingFiles; // [
$response->updatedAt; // 1614807865

foreach ($response->events as $result) {
    $result->object; // 'fine-tune-event' 
    $result->createdAt; // 1614807352
    $result->level; // 'info'
    $result->message; // 'Job enqueued. Waiting for jobs ahead to complete. Queue number =>  0.'
}

$response->hyperparams->batchSize; // 4 
$response->hyperparams->learningRateMultiplier; // 0.1 
$response->hyperparams->nEpochs; // 4 
$response->hyperparams->promptLossWeight; // 0.1

foreach ($response->resultFiles as $result) {
    $result->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
    $result->object; // 'file'
    $result->bytes; // 140
    $result->createdAt; // 1613779657
    $result->filename; // 'mydata.jsonl'
    $result->purpose; // 'fine-tune'
    $result->status; // 'succeeded'
    $result->statusDetails; // null
}

foreach ($response->validationFiles as $result) {
    $result->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
    // ...
}

foreach ($response->trainingFiles as $result) {
    $result->id; // 'file-XjGxS3KTG0uNmNOK362iJua3'
    // ...
}

$response->toArray(); // ['id' => 'ft-AF1WoRqd3aJAHsqc9NY7iL8F', ...]
```

#### `cancel`

Immediately cancel a fine-tune job.

```php
$response = $client->fineTunes()->cancel('ft-AF1WoRqd3aJAHsqc9NY7iL8F');

$response->id; // 'ft-AF1WoRqd3aJAHsqc9NY7iL8F'
$response->object; // 'fine-tune'
// ...
$response->status; // 'cancelled'
// ...

$response->toArray(); // ['id' => 'ft-AF1WoRqd3aJAHsqc9NY7iL8F', ...]
```

#### `list events`

Get fine-grained status updates for a fine-tune job.

```php
$response = $client->fineTunes()->listEvents('ft-AF1WoRqd3aJAHsqc9NY7iL8F');

$response->object; // 'list'

foreach ($response->data as $result) {
    $result->object; // 'fine-tune-event' 
    $result->createdAt; // 1614807352
    // ...
}

$response->toArray(); // ['object' => 'list', 'data' => [...]]
```

#### `list events streamed`

Get streamed fine-grained status updates for a fine-tune job.

```php
$stream = $client->fineTunes()->listEventsStreamed('ft-y3OpNlc8B5qBVGCCVsLZsDST');

foreach($stream as $response){
    $response->message;
}
// 1. iteration => 'Created fine-tune: ft-y3OpNlc8B5qBVGCCVsLZsDST'
// 2. iteration => 'Fine-tune costs $0.00'
// ...
// xx. iteration => 'Uploaded result file: file-ajLKUCMsFPrT633zqwr0eI4l'
// xx. iteration => 'Fine-tune succeeded'
```

</details>

## Meta Information

On all response objects you can access the meta information returned by the API via the `meta()` method.

```php
$response = $client->completions()->create([
    'model' => 'gpt-3.5-turbo-instruct',
    'prompt' => 'Say this is a test',
]);

$meta = $response->meta();

$meta->requestId; // '574a03e2faaf4e9fd703958e4ddc66f5'

$meta->openai->model; // 'gpt-3.5-turbo-instruct'
$meta->openai->organization; // 'org-jwe45798ASN82s'
$meta->openai->version; // '2020-10-01'
$meta->openai->processingMs; // 425

$meta->requestLimit->limit; // 3000
$meta->requestLimit->remaining; // 2999
$meta->requestLimit->reset; // '20ms'

$meta->tokenLimit->limit; // 250000
$meta->tokenLimit->remaining; // 249984
$meta->tokenLimit->reset; // '3ms'
```

The `toArray()` method returns the meta information in the form originally returned by the API.

```php
$meta->toArray();

// [ 
//   'x-request-id' => '574a03e2faaf4e9fd703958e4ddc66f5',
//   'openai-model' => 'gpt-3.5-turbo-instruct',
//   'openai-organization' => 'org-jwe45798ASN82s',
//   'openai-processing-ms' => 402,
//   'openai-version' => '2020-10-01',
//   'x-ratelimit-limit-requests' => 3000,
//   'x-ratelimit-remaining-requests' => 2999,
//   'x-ratelimit-reset-requests' => '20ms',
//   'x-ratelimit-limit-tokens' => 250000,
//   'x-ratelimit-remaining-tokens' => 249983,
//   'x-ratelimit-reset-tokens' => '3ms',
// ]
```

On streaming responses you can access the meta information on the response stream object.

```php
$stream = $client->completions()->createStreamed([
    'model' => 'gpt-3.5-turbo-instruct',
    'prompt' => 'Say this is a test',
]);
    
$stream->meta(); 
```

For further details about the rates limits and what to do if you hit them visit the [OpenAI documentation](https://platform.openai.com/docs/guides/rate-limits/rate-limits).

## Events

The client can tell you about every request it handles, which is handy for logging, tracking token usage and costs, or instrumenting your application. Pass any [PSR-14](https://www.php-fig.org/psr/psr-14/) event dispatcher to the factory, for example the one of Symfony or `league/event`:

```php
$client = OpenAI::factory()
    ->withApiKey($yourApiKey)
    ->withEventDispatcher($eventDispatcher) // any Psr\EventDispatcher\EventDispatcherInterface
    ->make();
```

For a dispatcher that is not PSR-14, such as the one of Laravel, pass a callable instead. It is called with each event:

```php
$client = OpenAI::factory()
    ->withApiKey($yourApiKey)
    ->withEventDispatcher(app('events')->dispatch(...))
    ->make();
```

Without an event dispatcher no events are dispatched, and nothing else changes.

### `RequestHandled`

An `OpenAI\Events\RequestHandled` event is dispatched after each request that has been handled successfully, except for streamed requests, which dispatch [`StreamOpened`](#streamopened) instead. It has two properties:

| Property | Description |
|----------|-------------|
| `payload` | What has been sent to the API: `method`, `uri`, `contentType`, `parameters` and the request specific `headers`. |
| `response` | What the method you called returns: a response object, or a `string` for endpoints that return raw content, such as `files()->download()`. |

```php
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Events\RequestHandled;
use OpenAI\Responses\Chat\CreateResponse;

// Register the listener the way your event dispatcher expects it. This is an example for Symfony.
$eventDispatcher->addListener(RequestHandled::class, function (RequestHandled $event): void {
    $event->payload->method->value; // 'POST'
    $event->payload->uri->toString(); // 'chat/completions'
    $event->payload->parameters; // ['model' => 'gpt-4o', 'messages' => [...]]

    if ($event->response instanceof CreateResponse) {
        $event->response->model; // 'gpt-4o-2024-08-06'
        $event->response->usage?->totalTokens; // 21
    }

    if ($event->response instanceof ResponseHasMetaInformationContract) {
        $event->response->meta()->requestId; // '574a03e2faaf4e9fd703958e4ddc66f5'
    }
});

$client->chat()->create([
    'model' => 'gpt-4o',
    'messages' => [
        ['role' => 'user', 'content' => 'Hello!'],
    ],
]);
```

A few things to keep in mind:

- Each request sent to the API dispatches exactly one event: this one, or `StreamOpened` for a streamed request.
- No event is dispatched when a request fails. The exception is thrown as usual, see [Troubleshooting](#troubleshooting).
- An exception thrown by a listener is not caught, so it reaches the code that called the client.
- The parameters of the payload are the ones you passed in, including prompts and uploaded files. Take care before writing them to a log.
- The fake client used for [testing](#testing) does not dispatch events.

### `StreamOpened`

An `OpenAI\Events\StreamOpened` event is dispatched by every method that returns a stream, such as `chat()->createStreamed()`, `responses()->createStreamed()` or `audio()->speechStreamed()`. It is dispatched once the API has accepted the request and the stream is open, before any of it has been read. It has two properties:

| Property | Description |
|----------|-------------|
| `payload` | What has been sent to the API, as for `RequestHandled`. |
| `meta` | The [meta information](#meta-information) of the response headers, such as the request ID and the rate limits. |

```php
use OpenAI\Events\StreamOpened;

$eventDispatcher->addListener(StreamOpened::class, function (StreamOpened $event): void {
    $event->payload->uri->toString(); // 'responses'
    $event->payload->parameters['model']; // 'gpt-4o'
    $event->meta->requestId; // '574a03e2faaf4e9fd703958e4ddc66f5'
});
```

The event tells you that a stream started, not what it returned:

- It does not hold the stream or any of its contents, so a listener can not read the stream ahead of your code. A stream has no complete response when the method returns, and collecting the chunks for an event would keep the whole stream in memory.
- Nothing is dispatched while the stream is read or when it ends, so the token usage and the duration of a streamed request are not available to listeners. Record those where you read the stream:

```php
$stream = $client->responses()->createStreamed([
    'model' => 'gpt-4o',
    'input' => 'Hello!',
]);

foreach ($stream as $response) {
    if ($response->event === 'response.completed') {
        $response->response->response->usage?->totalTokens; // 21
    }
}
```

- No event is dispatched when the stream can not be opened, or for an error that arrives while it is read. The exception is thrown as usual.

## Troubleshooting

### Timeout

You may run into a timeout when sending requests to the API. The default timeout depends on the HTTP client used.

You can increase the timeout by configuring the HTTP client and passing in to the factory.

This example illustrates how to increase the timeout using Guzzle.
```php
OpenAI::factory()
    ->withApiKey($apiKey)
    ->withOrganization($organization)
    ->withHttpClient(new \GuzzleHttp\Client(['timeout' => $timeout]))
    ->make();
```

## Testing

The package provides a fake implementation of the `OpenAI\Client` class that allows you to fake the API responses.

To test your code ensure you swap the `OpenAI\Client` class with the `OpenAI\Testing\ClientFake` class in your test case.

The fake responses are returned in the order they are provided while creating the fake client.

All responses are having a `fake()` method that allows you to easily create a response object by only providing the parameters relevant for your test case.

```php
use OpenAI\Testing\ClientFake;
use OpenAI\Responses\Completions\CreateResponse;

$client = new ClientFake([
    CreateResponse::fake([
        'choices' => [
            [
                'text' => 'awesome!',
            ],
        ],
    ]),
]);

$completion = $client->completions()->create([
    'model' => 'gpt-3.5-turbo-instruct',
    'prompt' => 'PHP is ',
]);

expect($completion['choices'][0]['text'])->toBe('awesome!');
```

In case of a streamed response you can optionally provide a resource holding the fake response data.

```php
use OpenAI\Testing\ClientFake;
use OpenAI\Responses\Chat\CreateStreamedResponse;

$client = new ClientFake([
    CreateStreamedResponse::fake(fopen('file.txt', 'r'))
]);

$completion = $client->chat()->createStreamed([
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'user', 'content' => 'Hello!'],
    ],
]);

expect($response->getIterator()->current())
    ->id->toBe('chatcmpl-6yo21W6LVo8Tw2yBf7aGf2g17IeIl');
```

After the requests have been sent there are various methods to ensure that the expected requests were sent:

```php
// assert completion create request was sent
$client->assertSent(Completions::class, function (string $method, array $parameters): bool {
    return $method === 'create' &&
        $parameters['model'] === 'gpt-3.5-turbo-instruct' &&
        $parameters['prompt'] === 'PHP is ';
});
// or
$client->completions()->assertSent(function (string $method, array $parameters): bool {
    // ...
});

// assert 2 completion create requests were sent
$client->assertSent(Completions::class, 2);

// assert no completion create requests were sent
$client->assertNotSent(Completions::class);
// or
$client->completions()->assertNotSent();

// assert no requests were sent
$client->assertNothingSent();
```

To write tests expecting the API request to fail you can provide a `Throwable` object as the response.

```php
$client = new ClientFake([
    new \OpenAI\Exceptions\ErrorException([
        'message' => 'The model `gpt-1` does not exist',
        'type' => 'invalid_request_error',
        'code' => null,
    ], 404)
]);

// the `ErrorException` will be thrown
$completion = $client->completions()->create([
    'model' => 'gpt-3.5-turbo-instruct',
    'prompt' => 'PHP is ',
]);
```

## Webhooks

The package includes a signature verifier for OpenAI webhooks. To verify the signature of incoming webhook requests, you can use the `OpenAI\Webhooks\WebhookSignatureVerifier` class. You get the signing secret when you [create a webhook endpoint](#webhooks-resource).

```php
use OpenAI\Webhooks\WebhookSignatureVerifier;
use OpenAI\Exceptions\WebhookVerificationException;

$verifier = new WebhookSignatureVerifier('whsec_{your-webhook-signing-secret}');

try {
    $verifier->verify($incomingRequest);
    
    // The request is verified
} catch (WebhookVerificationException $exception) {
    // The request could not be verified
}
```

## Services

### Azure

In order to use the Azure OpenAI Service, it is necessary to construct the client manually using the factory.

```php
$client = OpenAI::factory()
    ->withBaseUri('{your-resource-name}.openai.azure.com/openai/deployments/{deployment-id}')
    ->withHttpHeader('api-key', '{your-api-key}')
    ->withQueryParam('api-version', '{version}')
    ->make();
```

To use Azure, you must deploy a model, identified by the {deployment-id}, which is already incorporated into the API calls. As a result, you do not have to provide the model during the calls since it is included in the `BaseUri`.

Therefore, a basic sample completion call would be:

```php
$result = $client->completions()->create([
    'prompt' => 'PHP is'
]);
``` 

---

OpenAI PHP is an open-sourced software licensed under the **[MIT license](https://opensource.org/licenses/MIT)**.
