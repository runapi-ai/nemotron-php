<?php

declare(strict_types=1);

namespace RunApi\Nemotron;

use RunApi\Core\BaseClient;
use RunApi\Core\ClientOptions;
use RunApi\Nemotron\Resources\SpeechToText;

/** Nemotron audio transcription client. */
final class NemotronClient extends BaseClient
{
    public readonly SpeechToText $speechToText;

    public function __construct(ClientOptions $options = new ClientOptions())
    {
        parent::__construct($options);
        $this->speechToText = SpeechToText::fromHttp($this->http);
    }
}
