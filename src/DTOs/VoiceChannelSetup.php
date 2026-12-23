<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\VoiceChannelSetup\Action;
use \InfobipSDK\Enums\VoiceChannelSetupChannel;
use \SDKRuntime\Models\DTO;

final class VoiceChannelSetup extends DTO
{
    public Action $action;

    public string $applicationId;

    public VoiceChannelSetupChannel $channel;

    public string $entityId;
}
