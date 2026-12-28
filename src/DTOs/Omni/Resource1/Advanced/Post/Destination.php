<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \InfobipSDK\DTOs\To;
use \SDKRuntime\Models\DTO;

final class Destination extends DTO
{
    public string $messageId;

    public To $to;
}
