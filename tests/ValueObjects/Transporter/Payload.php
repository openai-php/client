<?php

use GuzzleHttp\Psr7\UploadedFile;
use Http\Discovery\Psr17Factory;
use OpenAI\Enums\Transporter\ContentType;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\File;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\Payload;
use OpenAI\ValueObjects\Transporter\QueryParams;
use Psr\Http\Message\StreamInterface;

it('has a method', function () {
    $payload = Payload::create('models', []);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);
    $queryParams = QueryParams::create();

    expect($payload->toRequest($baseUri, $headers, $queryParams)->getMethod())->toBe('POST');
});

it('has a uri', function () {
    $payload = Payload::list('models');

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);
    $queryParams = QueryParams::create()
        ->withParam('foo', 'bar')
        ->withParam('baz', 'qux');

    $uri = $payload->toRequest($baseUri, $headers, $queryParams)->getUri();

    expect($uri->getHost())->toBe('api.openai.com')
        ->and($uri->getScheme())->toBe('https')
        ->and($uri->getPath())->toBe('/v1/models')
        ->and($uri->getQuery())->toBe('foo=bar&baz=qux');
});

test('get verb sends lists and booleans like the official SDKs', function () {
    $payload = Payload::list('models', [
        'limit' => 10,
        'include' => ['first', 'second value'],
        'metadata' => ['key' => 'value'],
        'ids' => [],
        'enabled' => true,
        'archived' => false,
        'after' => null,
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);

    $uri = $payload->toRequest($baseUri, $headers, QueryParams::create())->getUri();

    expect(urldecode($uri->getQuery()))
        ->toBe('limit=10&include[]=first&include[]=second value&metadata[key]=value&enabled=true&archived=false');
});

test('get verb does not add an empty query', function () {
    $payload = Payload::list('models', ['ids' => [], 'after' => null]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);

    expect((string) $payload->toRequest($baseUri, $headers, QueryParams::create())->getUri())
        ->toBe('https://api.openai.com/v1/models');
});

test('get verb does not have a body', function () {
    $payload = Payload::list('models');

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);
    $queryParams = QueryParams::create();

    expect($payload->toRequest($baseUri, $headers, $queryParams)->getBody()->getContents())->toBe('');
});

test('delete verb sends its parameters as the query', function () {
    $payload = Payload::delete('agents/memory_stores/mem_123/notes', 'note_123', ['expected_revision' => 2]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);

    $request = $payload->toRequest($baseUri, $headers, QueryParams::create());

    expect($request->getMethod())->toBe('DELETE')
        ->and((string) $request->getUri())->toBe('https://api.openai.com/v1/agents/memory_stores/mem_123/notes/note_123?expected_revision=2')
        ->and($request->getBody()->getContents())->toBe('');
});

test('delete verb without parameters has no query', function () {
    $payload = Payload::delete('models', 'gpt-test');

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);

    expect((string) $payload->toRequest($baseUri, $headers, QueryParams::create())->getUri())
        ->toBe('https://api.openai.com/v1/models/gpt-test');
});

test('post verb has a body', function () {
    $payload = Payload::create('models', [
        'name' => 'test',
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withContentType(ContentType::JSON);
    $queryParams = QueryParams::create();

    expect($payload->toRequest($baseUri, $headers, $queryParams)->getBody()->getContents())->toBe(json_encode([
        'name' => 'test',
    ]));
});

test('builds upload request', function () {
    $payload = Payload::upload('files', [
        'purpose' => 'fine-tune',
        'file' => fileResourceResource(),
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getHeader('Content-Type')[0])
        ->toMatch('/multipart\/form-data; boundary=.+/');

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="purpose"')
        ->toContain('Content-Disposition: form-data; name="file"; filename="MyFile.jsonl"')
        ->toContain('{"prompt": "<prompt text>", "completion": "<ideal generated text>"}');
});

test('builds upload request with nested parameters', function () {
    $payload = Payload::upload('files', [
        'purpose' => 'fine-tune',
        'file' => fileResourceResource(),
        'expires_after' => [
            'anchor' => 'created_at',
            'seconds' => 2592000,
        ],
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain("Content-Disposition: form-data; name=\"expires_after[anchor]\"\r\n\r\ncreated_at\r\n")
        ->toContain("Content-Disposition: form-data; name=\"expires_after[seconds]\"\r\n\r\n2592000\r\n");
});

test('builds upload request with list parameters', function () {
    $payload = Payload::upload('audio/transcriptions', [
        'file' => fileResourceResource(),
        'model' => 'whisper-1',
        'timestamp_granularities' => ['word', 'segment'],
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain("Content-Disposition: form-data; name=\"timestamp_granularities[]\"\r\n\r\nword\r\n")
        ->toContain("Content-Disposition: form-data; name=\"timestamp_granularities[]\"\r\n\r\nsegment\r\n");
});

test('builds upload request with booleans', function () {
    $payload = Payload::upload('images/edits', [
        'image' => fileResourceResource(),
        'stream' => false,
        'flags' => [true],
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain("Content-Disposition: form-data; name=\"stream\"\r\n\r\nfalse\r\n")
        ->toContain("Content-Disposition: form-data; name=\"flags[]\"\r\n\r\ntrue\r\n");
});

test('builds upload request with files keyed by name', function () {
    $payload = Payload::upload('skills', [
        'files' => ['SKILL.md' => fileResourceResource(), 'calculate.py' => fileResourceResource()],
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="files[]"; filename="MyFile.jsonl"')
        ->not->toContain('files[SKILL.md]');
});

test('builds upload request with a named file', function (mixed $contents) {
    $payload = Payload::upload('files', [
        'purpose' => 'fine-tune',
        'file' => File::from($contents, 'training.jsonl'),
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="file"; filename="training.jsonl"')
        ->toContain('{"prompt": "<prompt text>", "completion": "<ideal generated text>"}');
})->with([
    'a string' => [fn (): string => '{"prompt": "<prompt text>", "completion": "<ideal generated text>"}'],
    'a resource' => [fn () => fileResourceResource()],
    'a stream' => [fn (): StreamInterface => (new Psr17Factory)->createStream('{"prompt": "<prompt text>", "completion": "<ideal generated text>"}')],
]);

test('builds upload request with an uploaded file under the name the user gave it', function (Closure $upload) {
    $payload = Payload::upload('files', [
        'purpose' => 'user_data',
        'file' => $upload(),
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="file"; filename="report.jsonl"')
        ->toContain('{"prompt": "<prompt text>", "completion": "<ideal generated text>"}');
})->with([
    'a PSR-7 uploaded file' => [fn (): UploadedFile => new UploadedFile(fileResourceResource(), size: null, errorStatus: UPLOAD_ERR_OK, clientFilename: 'report.jsonl')],
    'a Symfony or Laravel uploaded file' => [fn (): SplFileInfo => frameworkUploadedFile('report.jsonl')],
    'a wrapped uploaded file' => [fn (): File => File::from(frameworkUploadedFile('report.jsonl'))],
    'a renamed uploaded file' => [fn (): File => File::from(frameworkUploadedFile('other.jsonl'), 'report.jsonl')],
]);

test('builds upload request with a list of uploaded files', function () {
    $payload = Payload::upload('skills', [
        'files' => [frameworkUploadedFile('SKILL.md'), frameworkUploadedFile('calculate.py')],
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="files[]"; filename="SKILL.md"')
        ->toContain('Content-Disposition: form-data; name="files[]"; filename="calculate.py"');
});

test('builds upload request with a file object under its own name', function () {
    $payload = Payload::upload('files', [
        'purpose' => 'user_data',
        'file' => new SplFileInfo(__DIR__.'/../../Fixtures/MyFile.jsonl'),
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="file"; filename="MyFile.jsonl"');
});

test('refuses a file that has no name', function (Closure $file) {
    $file();
})->with([
    'a string' => [fn (): File => File::from('contents')],
    'a PSR-7 uploaded file without a client name' => [fn (): File => File::from(new UploadedFile(fileResourceResource(), size: null, errorStatus: UPLOAD_ERR_OK))],
])->throws(InvalidArgumentException::class, 'A file name is required');

test('refuses a file object that can not be opened', function () {
    File::from(new SplFileInfo(__DIR__.'/missing.jsonl'));
})->throws(InvalidArgumentException::class, 'could not be opened');

test('builds upload request with a list of named files', function () {
    $payload = Payload::upload('skills', [
        'files' => [
            File::from('# Basic math', 'basic_math/SKILL.md'),
            File::from('print(1 + 1)', 'basic_math/calculate.py'),
        ],
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="files[]"; filename="basic_math/SKILL.md"')
        ->toContain('Content-Disposition: form-data; name="files[]"; filename="basic_math/calculate.py"');
});

test('builds upload request with a named file whose name needs escaping', function (string $filename, string $expected) {
    $payload = Payload::upload('files', [
        'purpose' => 'user_data',
        'file' => File::from('contents', $filename),
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="file"; filename="'.$expected."\"\r\n");
})->with([
    'quotes' => ['my "final" notes.txt', 'my \\"final\\" notes.txt'],
    'a backslash' => ['a\\b.txt', 'a\\\\b.txt'],
    'line breaks' => ["notes.txt\r\nX-Injected: 1", 'notes.txtX-Injected: 1'],
]);

test('builds upload request with a content type guessed from the name of a named file', function () {
    $payload = Payload::upload('audio/transcriptions', [
        'file' => File::from('contents', 'speech.mp3'),
    ]);

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getBody()->getContents())
        ->toContain('Content-Disposition: form-data; name="file"; filename="speech.mp3"')
        ->toContain('Content-Type: audio/mpeg');
});

test('with header sends the header with the request', function () {
    $payload = Payload::list('agents')->withHeader('OpenAI-Beta', 'agents=v1');

    $baseUri = BaseUri::from('api.openai.com/v1');
    $headers = Headers::withAuthorization(ApiKey::from('foo'));
    $queryParams = QueryParams::create();

    $request = $payload->toRequest($baseUri, $headers, $queryParams);

    expect($request->getHeaderLine('OpenAI-Beta'))->toBe('agents=v1')
        ->and($request->getHeaderLine('Authorization'))->toBe('Bearer foo');
});

test('with header leaves the original payload unchanged', function () {
    $payload = Payload::list('agents');
    $payload->withHeader('OpenAI-Beta', 'agents=v1');

    $request = $payload->toRequest(BaseUri::from('api.openai.com/v1'), Headers::withAuthorization(ApiKey::from('foo')), QueryParams::create());

    expect($request->hasHeader('OpenAI-Beta'))->toBeFalse();
});

test('with header takes priority over a client header with the same name', function () {
    $payload = Payload::list('agents')->withHeader('OpenAI-Beta', 'agents=v1');

    $headers = Headers::withAuthorization(ApiKey::from('foo'))->withCustomHeader('OpenAI-Beta', 'assistants=v2');

    $request = $payload->toRequest(BaseUri::from('api.openai.com/v1'), $headers, QueryParams::create());

    expect($request->getHeaderLine('OpenAI-Beta'))->toBe('agents=v1');
});
