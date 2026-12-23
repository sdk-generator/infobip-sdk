<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsappChannelSetup\Action;
use \InfobipSDK\Enums\WhatsappChannelSetupChannel;
use \SDKRuntime\Models\DTO;

final class WhatsappChannelSetup extends DTO
{
    public Action $action;

    public string $applicationId;

    public WhatsappChannelSetupChannel $channel;

    public string $entityId;
}
