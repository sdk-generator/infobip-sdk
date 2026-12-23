<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\VoiceChannel;
use \SDKRuntime\Models\DTO;

final class WhatsappChannelSetup extends DTO
{
    public WhatsappChannelSetupAction $action;

    public string $applicationId;

    public VoiceChannel $channel;

    public string $entityId;
}
