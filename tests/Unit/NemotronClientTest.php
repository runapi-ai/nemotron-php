<?php

declare(strict_types=1);

namespace RunApi\Nemotron\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RunApi\Core\ClientOptions;
use RunApi\Core\Tests\Fixtures\QueueHttpClient;
use RunApi\Nemotron\NemotronClient;

final class NemotronClientTest extends TestCase
{
    public function testCreateAndGet(): void
    {
        $http = new QueueHttpClient([new Response(200, [], '{"id":"task_1"}'), new Response(200, [], '{"id":"task_1","status":"completed","text":"Hello","duration":12.64,"url":"https://file.runapi.ai/transcript.json","expires_at":"2026-12-01T00:00:00Z"}')]);
        $client = new NemotronClient(new ClientOptions(apiKey: 'test', httpClient: $http, maxRetries: 0));
        $params = ['model' => 'nemotron-3.5-transcribe', 'source_audio_url' => 'https://cdn.runapi.ai/public/samples/voice.mp3', 'timestamps' => false, 'target_language' => 'en'];
        $task = $client->speechToText->create($params);
        self::assertSame('task_1', $task->id);
        self::assertSame('POST', $http->requests[0]->getMethod());
        self::assertSame('/api/v1/nemotron/speech_to_text', $http->requests[0]->getUri()->getPath());
        self::assertSame($params, json_decode((string)$http->requests[0]->getBody(), true, flags: JSON_THROW_ON_ERROR));
        $result = $client->speechToText->get('task_1');
        self::assertSame('GET', $http->requests[1]->getMethod());
        self::assertSame('/api/v1/nemotron/speech_to_text/task_1', $http->requests[1]->getUri()->getPath());
        self::assertSame(['Hello', 12.64, 'https://file.runapi.ai/transcript.json', '2026-12-01T00:00:00Z'], [$result->text, $result->duration, $result->url, $result->expiresAt]);
    }
}
