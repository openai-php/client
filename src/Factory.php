<?php

namespace OpenAI;

use Closure;
use Exception;
use GuzzleHttp\Client as GuzzleClient;
use Http\Discovery\Psr18ClientDiscovery;
use OpenAI\Events\CallableEventDispatcher;
use OpenAI\Events\Dispatcher;
use OpenAI\Events\NullEventDispatcher;
use OpenAI\Transporters\HttpTransporter;
use OpenAI\ValueObjects\ApiKey;
use OpenAI\ValueObjects\Transporter\BaseUri;
use OpenAI\ValueObjects\Transporter\Headers;
use OpenAI\ValueObjects\Transporter\QueryParams;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\HttpClient\Psr18Client;

final class Factory
{
    /**
     * The API key for the requests.
     */
    private ?string $apiKey = null;

    /**
     * The admin API key for the requests that need one.
     */
    private ?string $adminApiKey = null;

    /**
     * The organization for the requests.
     */
    private ?string $organization = null;

    /**
     * The project for the requests.
     */
    private ?string $project = null;

    /**
     * The HTTP client for the requests.
     */
    private ?ClientInterface $httpClient = null;

    /**
     * The base URI for the requests.
     */
    private ?string $baseUri = null;

    /**
     * The HTTP headers for the requests.
     *
     * @var array<string, string>
     */
    private array $headers = [];

    /**
     * The query parameters for the requests.
     *
     * @var array<string, string|int>
     */
    private array $queryParams = [];

    private ?Closure $streamHandler = null;

    private ?EventDispatcherInterface $events = null;

    /**
     * Sets the API key for the requests.
     */
    public function withApiKey(string $apiKey): self
    {
        $this->apiKey = trim($apiKey);

        return $this;
    }

    /**
     * Sets the admin API key, which is only used for the requests that need one, such as the usage and the costs of an organization.
     */
    public function withAdminApiKey(string $adminApiKey): self
    {
        $this->adminApiKey = trim($adminApiKey);

        return $this;
    }

    /**
     * Sets the organization for the requests.
     */
    public function withOrganization(?string $organization): self
    {
        $this->organization = $organization;

        return $this;
    }

    /**
     * Sets the project for the requests.
     */
    public function withProject(?string $project): self
    {
        $this->project = $project;

        return $this;
    }

    /**
     * Sets the HTTP client for the requests.
     * If no client is provided the factory will try to find one using PSR-18 HTTP Client Discovery.
     */
    public function withHttpClient(ClientInterface $client): self
    {
        $this->httpClient = $client;

        return $this;
    }

    /**
     * Sets the stream handler for the requests. Not required when using Guzzle.
     */
    public function withStreamHandler(Closure $streamHandler): self
    {
        $this->streamHandler = $streamHandler;

        return $this;
    }

    /**
     * Sets the base URI for the requests.
     * If no URI is provided the factory will use the default OpenAI API URI.
     */
    public function withBaseUri(string $baseUri): self
    {
        $this->baseUri = $baseUri;

        return $this;
    }

    /**
     * Adds a custom HTTP header to the requests.
     */
    public function withHttpHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;

        return $this;
    }

    /**
     * Adds a custom query parameter to the request url.
     */
    public function withQueryParam(string $name, string $value): self
    {
        $this->queryParams[$name] = $value;

        return $this;
    }

    /**
     * Sets the event dispatcher: a PSR-14 event dispatcher, or a callable that receives each event for dispatchers that are not PSR-14.
     *
     * @param  EventDispatcherInterface|callable(object): mixed  $events
     */
    public function withEventDispatcher(EventDispatcherInterface|callable $events): self
    {
        $this->events = $events instanceof EventDispatcherInterface
            ? $events
            : new CallableEventDispatcher($events(...));

        return $this;
    }

    /**
     * Creates a new Open AI Client.
     */
    public function make(): Client
    {
        $baseUri = BaseUri::from($this->baseUri ?: 'api.openai.com/v1');

        $queryParams = QueryParams::create();
        foreach ($this->queryParams as $name => $value) {
            $queryParams = $queryParams->withParam($name, $value);
        }

        $client = $this->httpClient ??= Psr18ClientDiscovery::find();

        $sendAsync = $this->makeStreamHandler($client);

        $transporter = new HttpTransporter($client, $baseUri, $this->makeHeaders($this->apiKey), $queryParams, $sendAsync);

        $adminTransporter = $this->adminApiKey !== null
            ? new HttpTransporter($client, $baseUri, $this->makeHeaders($this->adminApiKey), $queryParams, $sendAsync)
            : null;

        $dispatcher = new Dispatcher($this->events ?? new NullEventDispatcher);

        return new Client($transporter, $dispatcher, $adminTransporter);
    }

    /**
     * Creates the headers of the requests sent with the given API key.
     */
    private function makeHeaders(?string $apiKey): Headers
    {
        $headers = Headers::create();

        if ($apiKey !== null) {
            $headers = Headers::withAuthorization(ApiKey::from($apiKey));
        }

        if ($this->organization !== null) {
            $headers = $headers->withOrganization($this->organization);
        }

        if ($this->project !== null) {
            $headers = $headers->withProject($this->project);
        }

        foreach ($this->headers as $name => $value) {
            $headers = $headers->withCustomHeader($name, $value);
        }

        return $headers;
    }

    /**
     * Creates a new stream handler for "stream" requests.
     */
    private function makeStreamHandler(ClientInterface $client): Closure
    {
        if (! is_null($this->streamHandler)) {
            return $this->streamHandler;
        }

        if ($client instanceof GuzzleClient) {
            return fn (RequestInterface $request): ResponseInterface => $client->send($request, ['stream' => true]);
        }

        if ($client instanceof Psr18Client) { // @phpstan-ignore class.notFound
            return fn (RequestInterface $request): ResponseInterface => $client->sendRequest($request); // @phpstan-ignore class.notFound
        }

        return function (RequestInterface $_): never {
            throw new Exception('To use stream requests you must provide an stream handler closure via the OpenAI factory.');
        };
    }
}
