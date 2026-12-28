<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PublicOutboundMessage extends DTO
{
    public stdClass $channel;
}
