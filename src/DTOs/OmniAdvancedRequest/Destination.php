<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\OmniAdvancedRequest;

use \InfobipSDK\DTOs\To;
use \SDKRuntime\Models\DTO;

final class Destination extends DTO
{
    public string $messageId;

    public To $to;
}
