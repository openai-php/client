# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/)
and this project adheres to [Semantic Versioning](https://semver.org/).

# v1.1.0 (2027-01-01)
### Added
 * Read the moderation results of chats and responses. ([#956](https://github.com/openai-php/client/pull/956))

### Fixed
 * Correct types of fake test resources; `assertNotSent()` no longer accepts an int. ([#946](https://github.com/openai-php/client/pull/946))
 * Parse `additional_tools` items on Responses and Conversations. ([#950](https://github.com/openai-php/client/pull/950))
 * Keep the SVG usage of generated images. ([#952](https://github.com/openai-php/client/pull/952))
 * Parse custom tool call outputs given as a list, and audio outputs. ([#953](https://github.com/openai-php/client/pull/953))
 * Do not duplicate trailing slash in base URI. ([#954](https://github.com/openai-php/client/pull/954))
 * Keep the item id and output index of streamed MCP events. ([#955](https://github.com/openai-php/client/pull/955))
 * Keep the edit state and output token details of images. ([#957](https://github.com/openai-php/client/pull/957))
 * Parse `configuration_update` items. ([#959](https://github.com/openai-php/client/pull/959))
 * Keep the `async` field of tools and tool calls. ([#963](https://github.com/openai-php/client/pull/963))

# v1.0.0 (2026-12-31)
### Added
 * Expose `message.refusal` and `delta.refusal` on Chat. ([#835](https://github.com/openai-php/client/pull/835))
 * Add the input token count endpoint of the Responses API. ([#844](https://github.com/openai-php/client/pull/844))
 * Add the compact endpoint of the Responses API. ([#845](https://github.com/openai-php/client/pull/845))
 * Add list, retrieve, update and delete for stored chat completions. ([#846](https://github.com/openai-php/client/pull/846))
 * Add Live session creation and SIP hangup. ([#859](https://github.com/openai-php/client/pull/859))
 * List the messages of a stored chat completion. ([#863](https://github.com/openai-php/client/pull/863))
 * Add `withHttpHeaders()` to scope HTTP headers to a client copy. ([#864](https://github.com/openai-php/client/pull/864))
 * Retrieve parsed vector store file content. ([#865](https://github.com/openai-php/client/pull/865))
 * Create Realtime GA client secrets. ([#866](https://github.com/openai-php/client/pull/866))
 * Add Uploads API to upload large files in parts. ([#873](https://github.com/openai-php/client/pull/873))
 * Add support for PHP 8.6. ([#877](https://github.com/openai-php/client/pull/877))
 * Add Usage and Costs API for organizations. ([#879](https://github.com/openai-php/client/pull/879))
 * Add the HTTP status code to `UnserializableResponse`. ([#880](https://github.com/openai-php/client/pull/880))
 * Add Content Provenance Checks API. ([#881](https://github.com/openai-php/client/pull/881))
 * Add agent session streaming. ([#882](https://github.com/openai-php/client/pull/882))
 * Add Agent Memory Stores API. ([#885](https://github.com/openai-php/client/pull/885))
 * Add Agent History Stores API. ([#886](https://github.com/openai-php/client/pull/886))
 * Support smarter file upload. ([#902](https://github.com/openai-php/client/pull/902))
 * Add accept, refer and reject for Live SIP calls. ([#907](https://github.com/openai-php/client/pull/907))
 * Add Webhook Endpoints API. ([#919](https://github.com/openai-php/client/pull/919))
 * Accept parameters such as `include` when retrieving a response. ([#927](https://github.com/openai-php/client/pull/927))
 * Support `string|array` output in `FunctionToolCallOutput`. ([#699](https://github.com/openai-php/client/pull/699))
 * Add event dispatch support via PSR-14. ([#286](https://github.com/openai-php/client/pull/286))

### Changed
 * Reject failed raw-response requests; `TransporterContract::requestContent()` gains a `$requireSuccess` parameter. ([#867](https://github.com/openai-php/client/pull/867))
 * Yield streamed events as they arrive. ([#872](https://github.com/openai-php/client/pull/872))
 * Send lists and booleans in requests like the official SDKs. ([#878](https://github.com/openai-php/client/pull/878))
 * Use readonly classes. ([#887](https://github.com/openai-php/client/pull/887))
 * Make protected members of final classes private. ([#892](https://github.com/openai-php/client/pull/892))
 * Throw for client errors without an error payload. ([#918](https://github.com/openai-php/client/pull/918))

### Fixed
 * Return the real Decisions API usage. ([#828](https://github.com/openai-php/client/pull/828))
 * Support more `tool_choice` types in Responses. ([#829](https://github.com/openai-php/client/pull/829))
 * Support image outputs and null code in code interpreter calls. ([#830](https://github.com/openai-php/client/pull/830))
 * Fall back to the error status when a Gemini error payload has no type. ([#832](https://github.com/openai-php/client/pull/832))
 * Stream every output item a non-streamed response parses. ([#833](https://github.com/openai-php/client/pull/833))
 * Accept `reasoning` alias in chat completion messages. ([#834](https://github.com/openai-php/client/pull/834))
 * Parse compaction and tool search items when listing conversation and response input items. ([#836](https://github.com/openai-php/client/pull/836))
 * Handle the `response.compaction.compacting` streaming event. ([#837](https://github.com/openai-php/client/pull/837))
 * Handle the `transcript.text.segment` event of streamed diarized transcriptions. ([#838](https://github.com/openai-php/client/pull/838))
 * Skip malformed entries of the `webhook-signature` header. ([#839](https://github.com/openai-php/client/pull/839))
 * Add the default fake fixtures of the streamed transcription and image responses. ([#840](https://github.com/openai-php/client/pull/840))
 * Parse the `local_shell` and `web_search_2025_08_26` tools of a response. ([#841](https://github.com/openai-php/client/pull/841))
 * Parse `reasoning_text` content of conversation messages. ([#842](https://github.com/openai-php/client/pull/842))
 * Add the fake fixture of `VectorStoreFileBatchResponse`. ([#843](https://github.com/openai-php/client/pull/843))
 * Parse custom tool calls of chat completions. ([#847](https://github.com/openai-php/client/pull/847))
 * Parse reasoning item content. ([#848](https://github.com/openai-php/client/pull/848))
 * Keep `logprobs` on streamed chat choices. ([#849](https://github.com/openai-php/client/pull/849))
 * Add `shutdown_date` to the models retrieve and list responses. ([#851](https://github.com/openai-php/client/pull/851))
 * Preserve output text `logprobs` in Responses. ([#853](https://github.com/openai-php/client/pull/853))
 * Parse reasoning text content part events. ([#854](https://github.com/openai-php/client/pull/854))
 * Expose `system_fingerprint` on streamed chat chunks. ([#856](https://github.com/openai-php/client/pull/856))
 * Keep `top_logprobs` and refusal logprobs on chat completions. ([#857](https://github.com/openai-php/client/pull/857))
 * Read `logprob` key in streamed transcription logprobs. ([#860](https://github.com/openai-php/client/pull/860))
 * Keep `logprobs` on streamed Responses output text events. ([#861](https://github.com/openai-php/client/pull/861))
 * Preserve sequence numbers on streamed refusal events. ([#862](https://github.com/openai-php/client/pull/862))
 * Expose `service_tier` on chat completions and streamed chunks. ([#868](https://github.com/openai-php/client/pull/868))
 * Expose `system_fingerprint` on legacy completions and streamed chunks. ([#869](https://github.com/openai-php/client/pull/869))
 * Decode multiline SSE data in streamed responses. ([#870](https://github.com/openai-php/client/pull/870))
 * Preserve SDK errors when response body reads fail. ([#871](https://github.com/openai-php/client/pull/871))
 * Preserve sequence numbers on the remaining streamed events. ([#874](https://github.com/openai-php/client/pull/874))
 * Read the failure reason and all events of a fine-tuning job. ([#875](https://github.com/openai-php/client/pull/875))
 * Read the newer agent and agent session fields. ([#883](https://github.com/openai-php/client/pull/883))
 * Preserve `defer_loading` for function and MCP tools. ([#884](https://github.com/openai-php/client/pull/884))
 * Join Responses output text without adding spaces. ([#895](https://github.com/openai-php/client/pull/895))
 * Add the missing webhook event types. ([#896](https://github.com/openai-php/client/pull/896))
 * Parse the `clock` tool in responses. ([#897](https://github.com/openai-php/client/pull/897))
 * Parse `in` and `nin` filters of the file search tool. ([#898](https://github.com/openai-php/client/pull/898))
 * Parse MCP tool filters that use `read_only`. ([#899](https://github.com/openai-php/client/pull/899))
 * Parse input files given by URL and images given by file id. ([#900](https://github.com/openai-php/client/pull/900))
 * Keep the `url`, `pattern` and `queries` of web search actions. ([#901](https://github.com/openai-php/client/pull/901))
 * Accept base64 encoded embedding responses. ([#903](https://github.com/openai-php/client/pull/903))
 * Parse web search tools without a context size and keep their filters. ([#904](https://github.com/openai-php/client/pull/904))
 * Keep the model and token usage of batches. ([#905](https://github.com/openai-php/client/pull/905))
 * Keep all reasoning settings of a response. ([#906](https://github.com/openai-php/client/pull/906))
 * Read the text verbosity of a response. ([#908](https://github.com/openai-php/client/pull/908))
 * Keep the conversation and the completion time of a response. ([#909](https://github.com/openai-php/client/pull/909))
 * Keep the audio of streamed chat completions. ([#910](https://github.com/openai-php/client/pull/910))
 * Add `cache_write_tokens` to `CreateResponseUsageInputTokenDetails`. ([#912](https://github.com/openai-php/client/pull/912))
 * Keep the text and image token counts of chat usage. ([#913](https://github.com/openai-php/client/pull/913))
 * Verify webhooks whose body was already read. ([#917](https://github.com/openai-php/client/pull/917))
 * Keep the usage, logprobs and languages of transcriptions. ([#920](https://github.com/openai-php/client/pull/920))
 * Add missing `agent.session.expired` enum. ([#921](https://github.com/openai-php/client/pull/921))
 * Preserve GPT Image metadata in generation and edit responses. ([#923](https://github.com/openai-php/client/pull/923))
 * Preserve image metadata in Responses partial-image events. ([#925](https://github.com/openai-php/client/pull/925))
 * Keep the tool usage and prompt cache settings of a response. ([#929](https://github.com/openai-php/client/pull/929))
 * Keep the status and the error type of MCP calls. ([#931](https://github.com/openai-php/client/pull/931))
 * Parse the `video_read` tool and its calls. ([#932](https://github.com/openai-php/client/pull/932))
 * Parse the outcome and budget events of agent sessions. ([#933](https://github.com/openai-php/client/pull/933))
 * Keep the error of a failed image generation call. ([#934](https://github.com/openai-php/client/pull/934))
 * Keep all settings of the image generation tool. ([#935](https://github.com/openai-php/client/pull/935))
 * Keep the memory limit and network policy of containers. ([#936](https://github.com/openai-php/client/pull/936))
 * Accept function tools without `parameters` or `strict`. ([#938](https://github.com/openai-php/client/pull/938))
 * Make `object` and `model` nullable on Chat. ([#939](https://github.com/openai-php/client/pull/939))
 * Make `choices` nullable on Chat stream. ([#942](https://github.com/openai-php/client/pull/942))
 * Name the HTTP status in the message of `UnserializableResponse`. ([#943](https://github.com/openai-php/client/pull/943))
 * Keep `video_seconds` on audio transcriptions usage. ([#944](https://github.com/openai-php/client/pull/944))

# v0.22.0 (2026-10-31)
### Added
 * Add Skills API. ([#808](https://github.com/openai-php/client/pull/808))
 * Add support for `shell` tool and skill attachments in Responses API. ([#811](https://github.com/openai-php/client/pull/811))
 * Add Decisions API. ([#812](https://github.com/openai-php/client/pull/812))
 * Add Agents API. ([#817](https://github.com/openai-php/client/pull/817))
 * Add Vaults API. ([#818](https://github.com/openai-php/client/pull/818))
 * Add Agent Environments API. ([#819](https://github.com/openai-php/client/pull/819))
 * Add Agent Sessions API. ([#820](https://github.com/openai-php/client/pull/820))

### Fixed
 * Fix missing `chunking_strategy` in vector store file responses. ([#805](https://github.com/openai-php/client/pull/805))
 * Trim streamed response data before decoding. ([#806](https://github.com/openai-php/client/pull/806))
 * Handle undocumented text web search results. ([#807](https://github.com/openai-php/client/pull/807))
 * Allow null names and boolean choice values in Decisions. ([#815](https://github.com/openai-php/client/pull/815))
 * Handle rate limit and server errors on Guzzle stream requests. ([#816](https://github.com/openai-php/client/pull/816))
 * Allow null `country` in web search user location. ([#821](https://github.com/openai-php/client/pull/821))
 * Keep keys of nested multipart parameters. ([#822](https://github.com/openai-php/client/pull/822))
 * Stop beta headers leaking into later requests. ([#823](https://github.com/openai-php/client/pull/823))
 * Read `reasoning_content` in streamed chat deltas. ([#824](https://github.com/openai-php/client/pull/824))
 * Support the `computer` tool and its batched actions. ([#825](https://github.com/openai-php/client/pull/825))

### Security
 * Harden `ResourceUri` against HttpClient path traversal. ([GHSA-g2jm-j3rw-vqcm](https://github.com/openai-php/client/security/advisories/GHSA-g2jm-j3rw-vqcm), [#813](https://github.com/openai-php/client/pull/813))

# v0.21.0 (2026-09-17)
### Added
 * Add support for programmatic tool calling in Responses API. ([#790](https://github.com/openai-php/client/pull/790))
 * Add support for `apply_patch` tool in Responses API. ([#794](https://github.com/openai-php/client/pull/794))

### Fixed
 * Optimize streamed response processing. ([#795](https://github.com/openai-php/client/pull/795))
 * Allow null `ranking_options` and `max_num_results` in `FileSearchTool`. ([#798](https://github.com/openai-php/client/pull/798))
 * Add `cache_write_tokens` to `CreateResponseUsagePromptTokensDetails`. ([#803](https://github.com/openai-php/client/pull/803))
 * Support web search image results and settings. ([#799](https://github.com/openai-php/client/pull/799))

# v0.20.1 (2026-07-20)
### Fixed
 * Fix `tool_search` missing from streaming. ([#789](https://github.com/openai-php/client/pull/789))
 * Fix missing namespaces from function tool call object. ([#788](https://github.com/openai-php/client/pull/788))
 * Fix nullable properties on mcp call & web search user location objects. ([#786](https://github.com/openai-php/client/pull/786))
 * Fix `compaction` missing from streaming. ([#787](https://github.com/openai-php/client/pull/787))

# v0.20.0 (2026-06-12)
### Added
 * Add support for `compaction` to Responses. ([#778](https://github.com/openai-php/client/pull/778))
 * Add support for `tool_search` to Responses. ([#772](https://github.com/openai-php/client/pull/772))
 * Add support for `extra_content` on Chat. ([#768](https://github.com/openai-php/client/pull/768))

### Fixed
 * Fix missing support for sequence numbers. ([#764](https://github.com/openai-php/client/pull/764))
 * Fix crash when missing vector store description. ([#765](https://github.com/openai-php/client/pull/765))
 * Fix crash for new `keep_alive` streaming type. ([#770](https://github.com/openai-php/client/pull/770))

# v0.19.2 (2026-04-19)
### Added
 * Add `phase` property to `OutputMessage`. ([#754](https://github.com/openai-php/client/pull/754))
 * Add streaming Ratelimit event. ([#761](https://github.com/openai-php/client/pull/761))

### Fixed
 * Fix reasoning content streaming. ([#751](https://github.com/openai-php/client/pull/751))
 * Fix `VectorStoreResponseFileCounts` attribute order. ([#756](https://github.com/openai-php/client/pull/756))
 * React properly to server and 'high demand' errors. ([#757](https://github.com/openai-php/client/pull/757))

# v0.19.1 (2026-03-17)
### Added
 * Add missing fields for output image generation. ([#742](https://github.com/openai-php/client/pull/742))
 * Add missing fields for file properties. ([#746](https://github.com/openai-php/client/pull/746))
 * Add missing vector store description. ([#747](https://github.com/openai-php/client/pull/747))
 * Add missing contract definition for `updateAttributes`. ([#748](https://github.com/openai-php/client/pull/748))

### Fixed
 * Add default call type for functions for Mistral compatibility. ([#744](https://github.com/openai-php/client/pull/744))

# v0.19.0 (2026-02-09)
### Added

* Add response streaming types ([#711](https://github.com/openai-php/client/pull/711))
* Add `response.queued` event to streamed responses ([#712](https://github.com/openai-php/client/pull/712))
* Add streamed response retrieval ([#713](https://github.com/openai-php/client/pull/713))
* Add image streaming support ([#720](https://github.com/openai-php/client/pull/720))
* Add webhook signature verification ([#722](https://github.com/openai-php/client/pull/722))
* Add `reasoning_content` field to `CreateResponseMessage` ([#737](https://github.com/openai-php/client/pull/737))

### Fixed

* Fix list items for conversation when `file_id` is null and `file_data` is missing ([#715](https://github.com/openai-php/client/pull/715))
* Handle optional values correctly in `Responses\CreateResponseType` ([#728](https://github.com/openai-php/client/pull/728))
* Add support for missing `url` on web search output ([#733](https://github.com/openai-php/client/pull/733))
* Add support for empty `keepalive` stream events ([#734](https://github.com/openai-php/client/pull/734))
* Do not bail early on `text/plain` responses unless JSON parsing fails ([#736](https://github.com/openai-php/client/pull/736))

### Build

* Test against PHP 8.5 ([#714](https://github.com/openai-php/client/pull/714))
* Bump `actions/checkout` from 5 to 6 ([#716](https://github.com/openai-php/client/pull/716))
* Bump `actions/cache` from 4 to 5 ([#724](https://github.com/openai-php/client/pull/724))

# v0.18.0 (2025-10-31)
### Added

* Add support for Gemini Flash (2.5 - Nano Banana) ([#685](https://github.com/openai-php/client/pull/685))
* Add diarized JSON response in TranscriptionResponseSegment ([#706](https://github.com/openai-php/client/pull/706))
* Add support for actions on web_search_call ([#707](https://github.com/openai-php/client/pull/707))
* Add usage to streamed completions ([#708](https://github.com/openai-php/client/pull/708))

### Fixed

* Fix missing properties on container file annotation ([#703](https://github.com/openai-php/client/pull/703))
* Fix missing containers interface on client ([#704](https://github.com/openai-php/client/pull/704))
* Allow bytes to be nullable on ContainerFileResponse ([#705](https://github.com/openai-php/client/pull/705))

# v0.17.1 (2025-10-09)
### Fixed
* Fix missing `Open-AI-Beta` header on all Assistant related requests. ([#701](https://github.com/openai-php/client/pull/701))
* Fix missing `filename` property on text annotation file. ([#696](https://github.com/openai-php/client/pull/701))

# v0.17.0 (2025-10-02)
### Added

* Add Conversation API ([#658](https://github.com/openai-php/client/pull/658))

### Fixed

* Handle object/string error responses with robust `ErrorException` ([#682](https://github.com/openai-php/client/pull/682))
* Increase nullability on Doubao image usage types ([#684](https://github.com/openai-php/client/pull/684))
* Add missing pagination fields to `files.list` ([#687](https://github.com/openai-php/client/pull/687))
* Fix undefined array key errors for xAI Responses API ([#689](https://github.com/openai-php/client/pull/689))
* Prevent registration of beta headers on all requests ([#688](https://github.com/openai-php/client/pull/688))

### Changed

* Deprecate Assistants API officially ([#679](https://github.com/openai-php/client/pull/679))

# v0.16.1 (2025-09-04)
### Added

* Add `sequence_number` support to `OutputTextDelta` ([#664](https://github.com/openai-php/client/pull/664))
* Add `web-search` tool option ([#665](https://github.com/openai-php/client/pull/665))
* Add support for reasoning text streaming events ([#673](https://github.com/openai-php/client/pull/673))

### Fixed

* Handle optional attributes in CreateResponse ([#662](https://github.com/openai-php/client/pull/662))
* Handle null require_approval in Response API ([#669](https://github.com/openai-php/client/pull/669))
* Support mcp error objects in response api ([#661](https://github.com/openai-php/client/pull/661))
* Support nested file search properties ([#670](https://github.com/openai-php/client/pull/670))
* Add missing properties to ListInputItems call ([#668](https://github.com/openai-php/client/pull/668))
* Remove extra spaces from json keys in ThreadRunStreamResponseFixture.txt ([#674](https://github.com/openai-php/client/pull/674))

# v0.16.0 (2025-08-26)
### Added

* Add GPT-5 support ([#639](https://github.com/openai-php/client/pull/639))
* Add support for `reasoning.summary` field ([#642](https://github.com/openai-php/client/pull/642))
* Add Container File API ([#648](https://github.com/openai-php/client/pull/648))
* Added raw response to Exceptions ([#643](https://github.com/openai-php/client/pull/643))
* Add `OverrideStrategy` enum for fakeable trait to support merge/replace ([#646](https://github.com/openai-php/client/pull/646))

### Fixed

* Fix support for fine-tuning with failed tuning job ([#651](https://github.com/openai-php/client/pull/651))
* Fix Response API support for MCP Connectors ([#654](https://github.com/openai-php/client/pull/654))

### Changed

* Rework exception handling to catch unhandled string/array crashes. ([#643](https://github.com/openai-php/client/pull/643))
* Detect HTTP 429 and throw RateLimitException ([#652](https://github.com/openai-php/client/pull/652))

## v0.15.0 (2025-08-04)
### Added

* Add `updateAttributes` method to `VectorStoresFiles` ([#626](https://github.com/openai-php/client/pull/626))
* Add support for chat completion audio modality ([#629](https://github.com/openai-php/client/pull/629))
* Add `Containers` API ([#636](https://github.com/openai-php/client/pull/636))
* Add `model` field to `CreateResponse` for embeddings ([#634](https://github.com/openai-php/client/pull/634))

### Fixed

* Fix streamed response tool call without arguments in VLLM ([#623](https://github.com/openai-php/client/pull/623))
* Fix support for `code_interpreter_call` on retrieve response ([#632](https://github.com/openai-php/client/pull/632))
* Fix JSON encoding to preserve UTF-8 characters using `JSON_UNESCAPED_UNICODE` ([#628](https://github.com/openai-php/client/pull/628))

## v0.14.0 (2025-06-24)
### Added
- Add helper method `output_text` to Responses API ([#579](https://github.com/openai-php/client/pull/579))
- Add support for response cancel in Responses API ([#588](https://github.com/openai-php/client/pull/588))
- Add support for Image Generation Tool to Responses API ([#594](https://github.com/openai-php/client/pull/594))
- Add streaming for Image Generation in Responses API ([#602](https://github.com/openai-php/client/pull/602))
- Add support for Code Interpreter to Responses API ([#610](https://github.com/openai-php/client/pull/610))
- Add support for Remote MCP Tool in Responses API ([#601](https://github.com/openai-php/client/pull/601))
- Add realtime ephemeral tokens ([#591](https://github.com/openai-php/client/pull/591))
- Add streaming support for Audio transcriptions ([#603](https://github.com/openai-php/client/pull/603))
- Add realtime key documentation ([#597](https://github.com/openai-php/client/pull/597))

### Fixed
- Add missing `index` to `CreateStreamedResponseToolCall` ([#562](https://github.com/openai-php/client/pull/562))
- Make `$parameters` optional in thread `create()` method ([#577](https://github.com/openai-php/client/pull/577))
- Support Azure `model.list` endpoint ([#599](https://github.com/openai-php/client/pull/599))
- Add `reasoning_effort` support to Assistants ([#606](https://github.com/openai-php/client/pull/606))
- Use proper parameter order in `Response` constructor ([#615](https://github.com/openai-php/client/pull/615))
- Support reused prompts/instructions in Responses API ([#616](https://github.com/openai-php/client/pull/616))

### Changed
- Use proper header notation for Responses API docs ([#596](https://github.com/openai-php/client/pull/596))
- Collapse legacy/deprecated sections by default in docs ([#609](https://github.com/openai-php/client/pull/609))

### Deprecated
- mark Assistants API as deprecated ([#607](https://github.com/openai-php/client/pull/607))
- mark Completions API as legacy ([#608](https://github.com/openai-php/client/pull/608))

## v0.13.0 (2025-05-14)
### Added
- Add support for Responses API ([#541](https://github.com/openai-php/client/pull/541))

### Fixed
- Add Throwable type support to ClientFake responses ([#576](https://github.com/openai-php/client/pull/576))

## v0.12.0 (2025-05-04)
### Changed
- Removed PHP 8.1 support

## v0.11.0 (2025-05-04)
### Added
- Add logprobs to Chat Response ([#533](https://github.com/openai-php/client/pull/533))
- Add ResponseHasMetaInformationContract contract to ThreadRunStepResponse ([#523](https://github.com/openai-php/client/pull/523))
- Add support for 'attributes' on vector store files ([#551](https://github.com/openai-php/client/pull/551))
- Add OpenAI compatibility support for Google Gemini ([#502](https://github.com/openai-php/client/pull/502))
- Add compatibility for Aliyun LLM APIs ([#530](https://github.com/openai-php/client/pull/530))
- Add ability to pass arguments to files list request ([#557](https://github.com/openai-php/client/pull/557))
- Add search vector store functionality ([#559](https://github.com/openai-php/client/pull/559))
- Add Image Response usage ([#571](https://github.com/openai-php/client/pull/571))
- Add category applied input types to moderation response ([#572](https://github.com/openai-php/client/pull/572))
- Add support for annotations in Chat response (Web Search) ([#564](https://github.com/openai-php/client/pull/564))
- Add test coverage for assistants streaming and related functionality ([#444](https://github.com/openai-php/client/pull/444))

### Changed
- Update GitHub Action deprecations & opt into Dependabot ([#544](https://github.com/openai-php/client/pull/544))
- Draw attention away from deprecated completions endpoints in docs ([#548](https://github.com/openai-php/client/pull/548))

### Fixed
- Fix type definition for responses in ClientFake::addResponses method ([#382](https://github.com/openai-php/client/pull/382))
- Fix Content retrieval in HttpTransport with custom HttpClient ([#343](https://github.com/openai-php/client/pull/343))
- Fix correct completion endpoint when logprobs missing ([#550](https://github.com/openai-php/client/pull/550))
- Fix chat completion choices to allow responses without logprobs field ([#554](https://github.com/openai-php/client/pull/554))
- Fix support for streaming of non-OpenAI models that return "ping" ([#556](https://github.com/openai-php/client/pull/556))
- Fix OpenRouter token usage response ([#560](https://github.com/openai-php/client/pull/560))
- Fix Gemini list models ([#567](https://github.com/openai-php/client/pull/567))

## v0.10.3 (2024-11-12)
### Added
- Add http status to ErrorException ([#487](https://github.com/openai-php/client/pull/487))
- Add `cached_usage` to CreateResponseUsage for Chat ([#494](https://github.com/openai-php/client/pull/494))
- Add moderation categories (Illicit*) ([#495](https://github.com/openai-php/client/pull/495))

### Fixed
- Fix missing parameters on FineTuning RetrieveJobResponse ([#496](https://github.com/openai-php/client/pull/496))
- Fix nullable description on Assistants Tool Function ([#484](https://github.com/openai-php/client/pull/484))
- Fix attachment key missing on ThreadMessageResponse ([#471](https://github.com/openai-php/client/pull/471))

## v0.10.2 (2024-10-17)
### Added
- Add `thread.run.incomplete` to ThreadRunStreamResponse ([#421](https://github.com/openai-php/client/pull/421))
- Add `withProject` to configure the project for the client ([#377](https://github.com/openai-php/client/pull/377))
- Add fake `b64_json` to support mocking ([#462](https://github.com/openai-php/client/pull/462))

### Fixed
- Fix image url content type to use `url` instead of `file_id` ([#422](https://github.com/openai-php/client/pull/422))
- Fix type error on VectorStoresFilesTestResources ([#460](https://github.com/openai-php/client/pull/460))
- Fix vector store cancel method ([#435](https://github.com/openai-php/client/pull/435))

## v0.10.1 (2024-06-06)
### Added
-  Add support for Assistants API v2 and Vector Stores endpoints ([#420](https://github.com/openai-php/client/pull/420))

### Docs
-  Add vector store endpoints documentation ([#420](https://github.com/openai-php/client/pull/420))

## v0.10.0-beta.1 (2024-05-27)
### Added
-  Add support for Assistants API v2 and Vector Stores endpoint ([#405](https://github.com/openai-php/client/pull/405))

## v0.9.2 (2024-05-27)
### Added
- Support for usage stream option on chat endpoint ([#398](https://github.com/openai-php/client/pull/398))

### Fixed
- Missing output parameter on streamed code interpreter output ([#406](https://github.com/openai-php/client/pull/406))

## v0.9.1 (2024-05-24)
### Added
- Add support for Batches endpoint ([#403](https://github.com/openai-php/client/pull/403))

## v0.9.0 (2024-05-21)
### Added
- Assistants: add streaming support ([#367](https://github.com/openai-php/client/pull/367))

## v0.8.5 (2024-04-15)
### Added
- Audio: add support for timestamp_granularities ([#374](https://github.com/openai-php/client/pull/374))

## v0.8.4 (2024-02-07)
### Fixed
- Fix default fake data for meta information ([#332](https://github.com/openai-php/client/pull/332))

## v0.8.3 (2024-02-02)
### Added
- ThreadRun: Add "usage" property to the response ([#330](https://github.com/openai-php/client/pull/330))

## v0.8.2 (2024-01-26)
### Fixed
- ThreadRunStep: "content" missing in response if result has not been submitted ([#319](https://github.com/openai-php/client/pull/319))
- Files: "bytes" in retrieve response is may null ([#325](https://github.com/openai-php/client/pull/325))

## v0.8.1 (2023-12-22)
### Added
- Add support for Assistants and Threads endpoint ([#271](https://github.com/openai-php/client/pull/271))
- Add stream support for Text To Speech ([#235](https://github.com/openai-php/client/pull/235))
- Add test resources for Assistants and Threads  ([#279](https://github.com/openai-php/client/pull/279))

### Changed
- Remove thread messages delete endpoint ([#309](https://github.com/openai-php/client/pull/309))

### Fixed
- Handle x-request-id in meta information ([#283](https://github.com/openai-php/client/pull/283))
- Handle meta information from azure headers ([#307](https://github.com/openai-php/client/pull/307))
- Add missing default system_fingerprint to chat create response fixture ([#308](https://github.com/openai-php/client/pull/308))
- Convert headers to lower case before creation meta information ([#306](https://github.com/openai-php/client/pull/306))

### Docs
- Remove threads list endpoint from README.md ([#275](https://github.com/openai-php/client/pull/275))
- Clarify assistants files docs ([#278](https://github.com/openai-php/client/pull/278))
- Fix image creation example ([#297](https://github.com/openai-php/client/pull/297))
- Fix outdated links ([#299](https://github.com/openai-php/client/pull/299))
- Add troubleshooting section and explain how to configure HTTP client timeouts

## v0.8.0 (2023-11-23)
### Added
-  Add support for Assistants and Threads endpoint ([#271](https://github.com/openai-php/client/pull/271))

## v0.8.0-beta.3 (2023-11-23)
### Removed
-  Remove `list()` from Threads resource

## v0.8.0-beta.2 (2023-11-14)
### Fixed
-  instruction on ThreadRunResponse may be nullable

## v0.7.10 (2023-11-14)
### Added
-  Add RetrieveJobResponseError and batch_size, learning_rate_multiplier parameters on RetrieveJobResponseHyperparameters for fine-tuning endpoint ([#255](https://github.com/openai-php/client/pull/255))

## v0.7.9 (2023-11-14)
### Added
-  Add revised_prompt property to CreateResponseData on the image create endpoint ([#257](https://github.com/openai-php/client/pull/257))

### Docs
- Fix model in one of the examples

## v0.8.0-beta.1 (2023-11-13)
### Added
-  Add support for Assistants and Threads endpoint ([#243](https://github.com/openai-php/client/pull/243))

## v0.7.8 (2023-11-07)
### Added
-  Add support for GTP-4 vision on the chat completion endpoint ([#241](https://github.com/openai-php/client/pull/241))

## v0.7.7 (2023-11-07)
### Added
-  Add support for tool calls on the chat completion endpoint ([#239](https://github.com/openai-php/client/pull/239))

## v0.7.6 (2023-11-06)
### Added
-  Add support for the audio speech endpoint ([#237](https://github.com/openai-php/client/pull/237))

## v0.7.5 (2023-11-06)
### Changed
- Update Models endpoint response object to the latest API changes ([#235](https://github.com/openai-php/client/pull/235))

### Docs
- Update FineTuning job id names ([#230](https://github.com/openai-php/client/pull/230))
- Use Chat resource as the primary example

## v0.7.4 (2023-10-21)
### Fixed
- nEpochs on RetrieveJobResponseHyperparameters may be string
- processingMs ond MetaInformationOpenAI may be null ([#218](https://github.com/openai-php/client/pull/218))

## v0.7.3 (2023-09-08)
### Added
- Add "has_more" to fine-tuning jobs and events list responses ([#206](https://github.com/openai-php/client/pull/206))

### Changed
- Add parameters to the fine-tuning jobs list request to filter the results ([#206](https://github.com/openai-php/client/pull/206))

### Fixed
- error_code may be int

## v0.7.2 (2023-08-31)
### Fixed
- Missing openai-version header from Azure

## v0.7.1 (2023-08-29)
### Fixed
- Typo in class name MetaInformationOpenAI

## v0.7.0 (2023-08-29)
### Added
- Add support for the fine-tuning API ([#199](https://github.com/openai-php/client/pull/199))
- Provide access to header / meta information for all responses ([#195](https://github.com/openai-php/client/pull/195))

### Changed
- Mark `FineTunes` resource as deprecated
- Mark `Edits` resource as deprecated
- Add missing moderation enums ([#178](https://github.com/openai-php/client/pull/178))

### Fixed
- Chat completion create response with function calling on Azure ([#184](https://github.com/openai-php/client/pull/184))
- Breaking change on OpenAI API regarding "transient" field in Audio translations ([#168](https://github.com/openai-php/client/pull/168))
- Docs: fix OpenAI URL

## v0.6.3 (2023-07-07)
### Fixed
- Breaking change on OpenAI API regarding "transient" field in Audio ([#160](https://github.com/openai-php/client/pull/160))

## v0.6.2 (2023-06-23)
### Changed
- Error handling: use error code as exception message if error message is empty ([#150](https://github.com/openai-php/client/pull/150))

### Fixed
- Error handling: Catch error in stream responses ([#150](https://github.com/openai-php/client/pull/150))
- Error handling: Handle errors where message is an array ([#150](https://github.com/openai-php/client/pull/150))

## v0.6.1 (2023-06-15)
### Fixed
- Chat/CreateResponse faking with function_call ([#145](https://github.com/openai-php/client/issues/145))

## v0.6.0 (2023-06-14)
### Added
- Add support for function calling in the Chat Completions API ([#144](https://github.com/openai-php/client/issues/144))

## v0.5.3 (2023-06-07)
### Fixed
- Exception handling for server error with non default content type header ([#134](https://github.com/openai-php/client/issues/134))
- Faking embedding responses for multidimensional vectors ([#131](https://github.com/openai-php/client/issues/131))

## v0.5.2 (2023-05-27)
### Added
- Add support for psr/http-message ^2.0 ([#130](https://github.com/openai-php/client/issues/130))

## v0.5.1 (2023-05-24)
### Fixed
- fix: stream broken after checking for errors (regression of [#113](https://github.com/openai-php/client/pull/113))

## v0.5.0 (2023-05-24)
### Added
- Support for HTTP base uri ([#106](https://github.com/openai-php/client/pull/106))

### Changed
- unify exception handling between HTTP client implementations ([#113](https://github.com/openai-php/client/pull/113))

### Fixed
- fix toArray() on `CreateStreamedResponseDelta` to match the original API response  ([#108](https://github.com/openai-php/client/pull/108))

### Docs
- explain usage for "OpenAI on Azure" ([#109](https://github.com/openai-php/client/pull/109))

## v0.4.2 (2023-04-12)
### Added
- Testing support ([#71](https://github.com/openai-php/client/pull/71))

### Changed
- Trim ApiKey before sending it to the API ([#101](https://github.com/openai-php/client/pull/101))

### Fixed
- Nullable fields on error response  ([#102](https://github.com/openai-php/client/pull/102))

## v0.4.1 (2023-03-24)
### Added
- Stream support ([#84](https://github.com/openai-php/client/pull/84))

## v0.4.0 (2023-03-17)
### Changed
- Removed dependency for `guzzlehttp/guzzle` and use PSR-18 client discovery instead ([#75](https://github.com/openai-php/client/pull/75))
- Add Client factory which allows for a custom HTTP client
- Client factory further accepts custom HTTP headers, query parameters and API URI

## v0.3.5 (2023-03-08)
### Fixed
- `status_details` can be a string in file responses. Affects Files and FineTunes resources ([#68](https://github.com/openai-php/client/pull/68))

## v0.3.4 (2023-03-03)
### Added
- `Audio` resource to turn audio into text powered by `whisper-1` ([#62](https://github.com/openai-php/client/pull/62))

## v0.3.3 (2023-03-02)
### Added
- `Chat` resource aka ChatGPT powered by `gpt-3.5-turbo` ([#60](https://github.com/openai-php/client/pull/60))

## v0.3.2 (2023-02-28)
### Fixed
- Nullable `finish_reason` on Completions `CreateResponse` ([#52](https://github.com/openai-php/client/pull/52), [545e0ab](https://github.com/openai-php/client/commit/545e0aba106fb0c60a86c2918f5209940b6dd26f))

## v0.3.1 (2023-02-07)
### Fixed
- Missing `events` on FineTunes `RetrieveResponse` ([#41](https://github.com/openai-php/client/pull/41))

## v0.3.0 (2023-01-03)
### Changed
- `OpenAI::client()` first argument changed from `apiToken` to `apiKey` ([#25](https://github.com/openai-php/client/pull/25))

### Fixed
- Getting contents from Guzzle's response causing issues with middleware ([#33](https://github.com/openai-php/client/pull/33))

## v0.2.1 (2022-11-09)
### Fixed
- FineTunes create response: `batch_size`, `learning_rate` and `fine_tuned_model` are nullable ([#16](https://github.com/openai-php/client/issues/16))
- File responses: add missing fields `status` and `status_details`

## v0.2.0 (2022-11-07)
### Added
- Add `images()` resource to interact with [DALL-E](https://platform.openai.com/docs/api-reference/images)

### Fixed
- Parse completions create response with logprobs correctly

## v0.1.0 (2022-10-20)
### Added
- First version
