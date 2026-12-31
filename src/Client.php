<?php

declare(strict_types=1);

namespace OpenAI;

use OpenAI\Contracts\ClientContract;
use OpenAI\Contracts\DispatcherContract;
use OpenAI\Contracts\Resources\LiveContract;
use OpenAI\Contracts\Resources\RealtimeContract;
use OpenAI\Contracts\Resources\ThreadsContract;
use OpenAI\Contracts\Resources\VectorStoresContract;
use OpenAI\Contracts\TransporterContract;
use OpenAI\Resources\Agents;
use OpenAI\Resources\Assistants;
use OpenAI\Resources\Audio;
use OpenAI\Resources\Batches;
use OpenAI\Resources\Chat;
use OpenAI\Resources\Completions;
use OpenAI\Resources\Containers;
use OpenAI\Resources\ContentProvenanceChecks;
use OpenAI\Resources\Conversations;
use OpenAI\Resources\Decisions;
use OpenAI\Resources\Edits;
use OpenAI\Resources\Embeddings;
use OpenAI\Resources\Files;
use OpenAI\Resources\FineTunes;
use OpenAI\Resources\FineTuning;
use OpenAI\Resources\Images;
use OpenAI\Resources\Live;
use OpenAI\Resources\Models;
use OpenAI\Resources\Moderations;
use OpenAI\Resources\Realtime;
use OpenAI\Resources\Responses;
use OpenAI\Resources\Skills;
use OpenAI\Resources\Threads;
use OpenAI\Resources\Uploads;
use OpenAI\Resources\Usage;
use OpenAI\Resources\Vaults;
use OpenAI\Resources\VectorStores;
use OpenAI\Resources\Webhooks;

final readonly class Client implements ClientContract
{
    /**
     * Creates a Client instance with the given transporter and event dispatcher.
     * The admin transporter is used for the requests that need an admin API key, if there is one.
     */
    public function __construct(
        private TransporterContract $transporter,
        private DispatcherContract $events,
        private ?TransporterContract $adminTransporter = null,
    ) {
        // ..
    }

    /**
     * Creates a client with additional headers, using the same HTTP client and configuration.
     *
     * @param  array<string, string>  $headers
     */
    public function withHttpHeaders(array $headers): self
    {
        $transporter = clone $this->transporter;
        $adminTransporter = $this->adminTransporter instanceof TransporterContract ? clone $this->adminTransporter : null;

        foreach ($headers as $name => $value) {
            $transporter = $transporter->addHeader($name, $value);
            $adminTransporter = $adminTransporter?->addHeader($name, $value);
        }

        return new self($transporter, $this->events, $adminTransporter);
    }

    /**
     * Manage responses to assist models with tasks.
     *
     * @see https://platform.openai.com/docs/api-reference/responses
     */
    public function responses(): Responses
    {
        return new Responses($this->transporter, $this->events);
    }

    /**
     * Create and manage conversations to store and retrieve conversation state across Response API calls.
     *
     * @see https://platform.openai.com/docs/api-reference/conversations
     */
    public function conversations(): Conversations
    {
        return new Conversations($this->transporter, $this->events);
    }

    /**
     * Given a prompt, the model will return one or more predicted completions, and can also return the probabilities
     * of alternative tokens at each position.
     *
     * @see https://platform.openai.com/docs/api-reference/completions
     */
    public function completions(): Completions
    {
        return new Completions($this->transporter, $this->events);
    }

    /**
     * Given a chat conversation, the model will return a chat completion response.
     *
     * @see https://platform.openai.com/docs/api-reference/chat
     */
    public function chat(): Chat
    {
        return new Chat($this->transporter, $this->events);
    }

    /**
     * Create and manage containers for use with the Code Interpreter tool.
     *
     * @see https://platform.openai.com/docs/api-reference/containers
     */
    public function containers(): Containers
    {
        return new Containers($this->transporter, $this->events);
    }

    /**
     * Create and manage skills for use with the Responses API shell tools.
     *
     * @see https://developers.openai.com/api/reference/resources/skills
     */
    public function skills(): Skills
    {
        return new Skills($this->transporter, $this->events);
    }

    /**
     * Create and manage reusable agents.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents
     */
    public function agents(): Agents
    {
        return new Agents($this->transporter, $this->events);
    }

    /**
     * Store credentials for MCP servers and OpenAI-hosted environments.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/vaults
     */
    public function vaults(): Vaults
    {
        return new Vaults($this->transporter, $this->events);
    }

    /**
     * Get a vector representation of a given input that can be easily consumed by machine learning models and algorithms.
     *
     * @see https://platform.openai.com/docs/api-reference/embeddings
     */
    public function embeddings(): Embeddings
    {
        return new Embeddings($this->transporter, $this->events);
    }

    /**
     * Learn how to turn audio into text.
     *
     * @see https://platform.openai.com/docs/api-reference/audio
     */
    public function audio(): Audio
    {
        return new Audio($this->transporter, $this->events);
    }

    /**
     * Given a prompt and an instruction, the model will return an edited version of the prompt.
     *
     * @see https://platform.openai.com/docs/api-reference/edits
     */
    public function edits(): Edits
    {
        return new Edits($this->transporter, $this->events);
    }

    /**
     * Files are used to upload documents that can be used with features like Fine-tuning.
     *
     * @see https://platform.openai.com/docs/api-reference/files
     */
    public function files(): Files
    {
        return new Files($this->transporter, $this->events);
    }

    /**
     * Get the usage and the costs of an organization. This requires an admin API key,
     * which can be set next to the other one with `OpenAI::factory()->withAdminApiKey()`.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage
     */
    public function usage(): Usage
    {
        return new Usage($this->adminTransporter ?? $this->transporter, $this->events);
    }

    /**
     * Upload large files in several parts.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads
     */
    public function uploads(): Uploads
    {
        return new Uploads($this->transporter, $this->events);
    }

    /**
     * List and describe the various models available in the API.
     *
     * @see https://platform.openai.com/docs/api-reference/models
     */
    public function models(): Models
    {
        return new Models($this->transporter, $this->events);
    }

    /**
     * Manage fine-tuning jobs to tailor a model to your specific training data.
     *
     * @see https://platform.openai.com/docs/api-reference/fine-tuning
     */
    public function fineTuning(): FineTuning
    {
        return new FineTuning($this->transporter, $this->events);
    }

    /**
     * Manage fine-tuning jobs to tailor a model to your specific training data.
     *
     * @see https://platform.openai.com/docs/api-reference/fine-tunes
     * @deprecated OpenAI has deprecated this endpoint and will stop working by January 4, 2024.
     * https://openai.com/blog/gpt-3-5-turbo-fine-tuning-and-api-updates#updated-gpt-3-models
     */
    public function fineTunes(): FineTunes
    {
        return new FineTunes($this->transporter, $this->events);
    }

    /**
     * Evaluate text, images, or both against a list of questions.
     *
     * @see https://developers.openai.com/api/docs/guides/decisions
     */
    public function decisions(): Decisions
    {
        return new Decisions($this->transporter, $this->events);
    }

    /**
     * Given an input text, outputs if the model classifies it as violating OpenAI's content policy.
     *
     * @see https://platform.openai.com/docs/api-reference/moderations
     */
    public function moderations(): Moderations
    {
        return new Moderations($this->transporter, $this->events);
    }

    /**
     * Check whether a file contains known OpenAI provenance signals.
     *
     * @see https://developers.openai.com/api/reference/resources/content_provenance_checks
     */
    public function contentProvenanceChecks(): ContentProvenanceChecks
    {
        return new ContentProvenanceChecks($this->transporter, $this->events);
    }

    /**
     * Given a prompt and/or an input image, the model will generate a new image.
     *
     * @see https://platform.openai.com/docs/api-reference/images
     */
    public function images(): Images
    {
        return new Images($this->transporter, $this->events);
    }

    /**
     * Build assistants that can call models and use tools to perform tasks.
     *
     * @see https://platform.openai.com/docs/api-reference/assistants
     */
    public function assistants(): Assistants
    {
        return new Assistants($this->transporter, $this->events);
    }

    /**
     * Manage Live sessions.
     *
     * @see https://developers.openai.com/api/reference/resources/live
     */
    public function live(): LiveContract
    {
        return new Live($this->transporter, $this->events);
    }

    /**
     * Communicate with a model in real time using WebRTC or WebSockets.
     *
     * @see https://platform.openai.com/docs/api-reference/realtime
     */
    public function realtime(): RealtimeContract
    {
        return new Realtime($this->transporter, $this->events);
    }

    /**
     * Create threads that assistants can interact with.
     *
     * @see https://platform.openai.com/docs/api-reference/threads
     */
    public function threads(): ThreadsContract
    {
        return new Threads($this->transporter, $this->events);
    }

    /**
     * Create large batches of API requests for asynchronous processing. The Batch API returns completions within 24 hours.
     *
     * @see https://platform.openai.com/docs/api-reference/batch
     */
    public function batches(): Batches
    {
        return new Batches($this->transporter, $this->events);
    }

    /**
     * Create and update vector stores that assistants can interact with
     *
     * @see https://platform.openai.com/docs/api-reference/vector-stores
     */
    public function vectorStores(): VectorStoresContract
    {
        return new VectorStores($this->transporter, $this->events);
    }

    /**
     * Manage the endpoints that receive webhook events of the current project.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/create
     */
    public function webhooks(): Webhooks
    {
        return new Webhooks($this->transporter, $this->events);
    }
}
