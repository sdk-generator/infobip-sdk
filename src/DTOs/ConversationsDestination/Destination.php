<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ConversationsDestination;

use \InfobipSDK\Enums\Destination\DestinationType;
use \SDKRuntime\Models\DTO;

final class Destination extends DTO
{
    public DestinationType $type;
}
