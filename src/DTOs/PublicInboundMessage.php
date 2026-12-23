<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PublicInboundMessage extends DTO
{
    public stdClass $channel;
}
