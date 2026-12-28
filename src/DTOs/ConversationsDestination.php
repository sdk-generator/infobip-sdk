<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Destination\DestinationType;
use \SDKRuntime\Models\DTO;

final class ConversationsDestination extends DTO
{
    public DestinationType $type;

    public string $displayName;
}
