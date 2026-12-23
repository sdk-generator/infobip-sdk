<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\VoiceChannelSetup\Action;
use \InfobipSDK\Enums\Channel3;
use \SDKRuntime\Models\DTO;

final class VoiceChannelSetup extends DTO
{
    public Action $action;

    public string $applicationId;

    public Channel3 $channel;

    public string $entityId;
}
