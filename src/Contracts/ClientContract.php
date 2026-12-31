<?php

namespace OpenAI\Contracts;

use OpenAI\Contracts\Resources\AgentsContract;
use OpenAI\Contracts\Resources\AssistantsContract;
use OpenAI\Contracts\Resources\AudioContract;
use OpenAI\Contracts\Resources\BatchesContract;
use OpenAI\Contracts\Resources\ChatContract;
use OpenAI\Contracts\Resources\CompletionsContract;
use OpenAI\Contracts\Resources\ContainersContract;
use OpenAI\Contracts\Resources\ContentProvenanceChecksContract;
use OpenAI\Contracts\Resources\ConversationsContract;
use OpenAI\Contracts\Resources\DecisionsContract;
use OpenAI\Contracts\Resources\EditsContract;
use OpenAI\Contracts\Resources\EmbeddingsContract;
use OpenAI\Contracts\Resources\FilesContract;
use OpenAI\Contracts\Resources\FineTunesContract;
use OpenAI\Contracts\Resources\FineTuningContract;
use OpenAI\Contracts\Resources\ImagesContract;
use OpenAI\Contracts\Resources\LiveContract;
use OpenAI\Contracts\Resources\ModelsContract;
use OpenAI\Contracts\Resources\ModerationsContract;
use OpenAI\Contracts\Resources\RealtimeContract;
use OpenAI\Contracts\Resources\ResponsesContract;
use OpenAI\Contracts\Resources\SkillsContract;
use OpenAI\Contracts\Resources\ThreadsContract;
use OpenAI\Contracts\Resources\UploadsContract;
use OpenAI\Contracts\Resources\UsageContract;
use OpenAI\Contracts\Resources\VaultsContract;
use OpenAI\Contracts\Resources\VectorStoresContract;
use OpenAI\Contracts\Resources\WebhooksContract;

interface ClientContract
{
    /**
     * Given a prompt, the model will return one or more predicted completions, and can also return the probabilities
     * of alternative tokens at each position.
     *
     * @see https://platform.openai.com/docs/api-reference/completions
     */
    public function completions(): CompletionsContract;

    /**
     * Manage responses to assist models with tasks.
     *
     * @see https://platform.openai.com/docs/api-reference/responses
     */
    public function responses(): ResponsesContract;

    /**
     * Create and manage conversations to store and retrieve conversation state across Response API calls.
     *
     * @see https://platform.openai.com/docs/api-reference/conversations
     */
    public function conversations(): ConversationsContract;

    /**
     * Manage Live sessions.
     *
     * @see https://developers.openai.com/api/reference/resources/live
     */
    public function live(): LiveContract;

    /**
     * Communicate with a GPT-4o class model in real time using WebRTC or WebSockets. Supports text and audio inputs and outputs, along with audio transcriptions.
     *
     * @see https://platform.openai.com/docs/api-reference/realtime-sessions
     */
    public function realtime(): RealtimeContract;

    /**
     * Given a chat conversation, the model will return a chat completion response.
     *
     * @see https://platform.openai.com/docs/api-reference/chat
     */
    public function chat(): ChatContract;

    /**
     * Create and manage containers for use with the Code Interpreter tool.
     *
     * @see https://platform.openai.com/docs/api-reference/containers
     */
    public function containers(): ContainersContract;

    /**
     * Create and manage skills for use with the Responses API shell tools.
     *
     * @see https://developers.openai.com/api/reference/resources/skills
     */
    public function skills(): SkillsContract;

    /**
     * Create and manage reusable agents.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents
     */
    public function agents(): AgentsContract;

    /**
     * Store credentials for MCP servers and OpenAI-hosted environments.
     *
     * @see https://developers.openai.com/api/reference/resources/beta/subresources/agents/subresources/vaults
     */
    public function vaults(): VaultsContract;

    /**
     * Evaluate text, images, or both against a list of questions.
     *
     * @see https://developers.openai.com/api/docs/guides/decisions
     */
    public function decisions(): DecisionsContract;

    /**
     * Get a vector representation of a given input that can be easily consumed by machine learning models and algorithms.
     *
     * @see https://platform.openai.com/docs/api-reference/embeddings
     */
    public function embeddings(): EmbeddingsContract;

    /**
     * Learn how to turn audio into text.
     *
     * @see https://platform.openai.com/docs/api-reference/audio
     */
    public function audio(): AudioContract;

    /**
     * Given a prompt and an instruction, the model will return an edited version of the prompt.
     *
     * @see https://platform.openai.com/docs/api-reference/edits
     * @deprecated OpenAI has deprecated this endpoint and will stop working by January 4, 2024.
     * https://openai.com/blog/gpt-4-api-general-availability#deprecation-of-the-edits-api
     */
    public function edits(): EditsContract;

    /**
     * Files are used to upload documents that can be used with features like Fine-tuning.
     *
     * @see https://platform.openai.com/docs/api-reference/files
     */
    public function files(): FilesContract;

    /**
     * Get the usage and the costs of an organization. This requires an admin API key.
     *
     * @see https://developers.openai.com/api/reference/resources/admin/subresources/organization/subresources/usage
     */
    public function usage(): UsageContract;

    /**
     * Upload large files in several parts.
     *
     * @see https://developers.openai.com/api/reference/resources/uploads
     */
    public function uploads(): UploadsContract;

    /**
     * List and describe the various models available in the API.
     *
     * @see https://platform.openai.com/docs/api-reference/models
     */
    public function models(): ModelsContract;

    /**
     * Manage fine-tuning jobs to tailor a model to your specific training data.
     *
     * @see https://platform.openai.com/docs/api-reference/fine-tuning
     */
    public function fineTuning(): FineTuningContract;

    /**
     * Manage fine-tuning jobs to tailor a model to your specific training data.
     *
     * @see https://platform.openai.com/docs/api-reference/fine-tunes
     * @deprecated OpenAI has deprecated this endpoint and will stop working by January 4, 2024.
     * https://openai.com/blog/gpt-3-5-turbo-fine-tuning-and-api-updates#updated-gpt-3-models
     */
    public function fineTunes(): FineTunesContract;

    /**
     * Given an input text, outputs if the model classifies it as violating OpenAI's content policy.
     *
     * @see https://platform.openai.com/docs/api-reference/moderations
     */
    public function moderations(): ModerationsContract;

    /**
     * Check whether a file contains known OpenAI provenance signals.
     *
     * @see https://developers.openai.com/api/reference/resources/content_provenance_checks
     */
    public function contentProvenanceChecks(): ContentProvenanceChecksContract;

    /**
     * Given a prompt and/or an input image, the model will generate a new image.
     *
     * @see https://platform.openai.com/docs/api-reference/images
     */
    public function images(): ImagesContract;

    /**
     * Build assistants that can call models and use tools to perform tasks.
     *
     * @see https://platform.openai.com/docs/api-reference/assistants
     * @deprecated OpenAI has deprecated this endpoint and will stop working by August 26, 2026.
     * https://platform.openai.com/docs/guides/migrate-to-responses#assistants-api
     */
    public function assistants(): AssistantsContract;

    /**
     * Create threads that assistants can interact with.
     *
     * @see https://platform.openai.com/docs/api-reference/threads
     * @deprecated OpenAI has deprecated this endpoint and will stop working by August 26, 2026.
     * https://platform.openai.com/docs/guides/migrate-to-responses#assistants-api
     */
    public function threads(): ThreadsContract;

    /**
     * Create large batches of API requests for asynchronous processing. The Batch API returns completions within 24 hours.
     *
     * @see https://platform.openai.com/docs/api-reference/batch
     */
    public function batches(): BatchesContract;

    /**
     * Create and update vector stores that assistants can interact with
     *
     * @see https://platform.openai.com/docs/api-reference/vector-stores
     */
    public function vectorStores(): VectorStoresContract;

    /**
     * Manage the endpoints that receive webhook events of the current project.
     *
     * @see https://developers.openai.com/api/reference/resources/webhooks/methods/create
     */
    public function webhooks(): WebhooksContract;
}
