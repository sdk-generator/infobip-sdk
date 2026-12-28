<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsappChannelSetup\Action;
use \InfobipSDK\Enums\VoiceChannelSetupChannel;
use \SDKRuntime\Models\DTO;

final class WhatsappChannelSetup extends DTO
{
    public Action $action;

    public string $applicationId;

    public VoiceChannelSetupChannel $channel;

    public string $entityId;
}
