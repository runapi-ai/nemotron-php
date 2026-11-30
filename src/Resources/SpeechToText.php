<?php

declare(strict_types=1);

namespace RunApi\Nemotron\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\Nemotron\Models\CompletedSpeechToTextResponse;
use RunApi\Nemotron\Models\SpeechToTextResponse;

/**
 * Transcribes audio with Nemotron 3.5.
 */
readonly class SpeechToText extends TypedConfiguredResource
{
    /**
     * Submits a Nemotron speech-to-text task and returns immediately with a task id.
     *
     * @param array{
     *   model: string,
     *   source_audio_url: string,
     *   callback_url?: string,
     *   target_language?: string,
     *   timestamps?: bool,
     * } $params
     */
    public function create(array $params, ?RequestOptions $options = null): TaskCreateResponse
    {
        return parent::create($params, $options);
    }

    /**
     * Fetches the current status of a Nemotron speech-to-text task by id.
     */
    public function get(string $id, ?RequestOptions $options = null): SpeechToTextResponse
    {
        $response = parent::get($id, $options);

        /** @var SpeechToTextResponse $response */
        return $response;
    }

    /**
     * Submits a Nemotron speech-to-text task and polls until it completes.
     *
     * @param array{
     *   model: string,
     *   source_audio_url: string,
     *   callback_url?: string,
     *   target_language?: string,
     *   timestamps?: bool,
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedSpeechToTextResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedSpeechToTextResponse $response */
        return $response;
    }

    /**
     * Create the resource using the shared RunAPI HTTP transport.
     */
    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/nemotron/speech_to_text',
            SpeechToTextResponse::class,
            CompletedSpeechToTextResponse::class,
            'speech-to-text',
            SpeechToTextResponse::class,
            CompletedSpeechToTextResponse::class,
        );
    }
}
