<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Destination7 extends DTO
{
    public string $messageId;

    public To $to;
}
