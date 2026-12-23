<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553VoiceChannel;
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553VoiceChannelSetup extends DTO
{
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553VoiceChannelSetupAction $action;

    public string $applicationId;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553VoiceChannel $channel;

    public string $entityId;
}
