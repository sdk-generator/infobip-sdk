<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsappChannelSetup;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Models\DTO;

final class Action extends DTO
{
    public string $description;

    public MoActionType $type;
}
