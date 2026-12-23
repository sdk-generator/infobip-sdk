<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\VoiceChannel;
use \SDKRuntime\Models\DTO;

final class VoiceChannelSetup extends DTO
{
    public VoiceChannelSetupAction $action;

    public string $applicationId;

    public VoiceChannel $channel;

    public string $entityId;
}
