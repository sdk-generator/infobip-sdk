<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Channel3;
use \SDKRuntime\Models\DTO;

final class WhatsappChannelSetup extends DTO
{
    public WhatsappChannelSetupAction $action;

    public string $applicationId;

    public Channel3 $channel;

    public string $entityId;
}
