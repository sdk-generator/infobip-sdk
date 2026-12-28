<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Omni\Resource1\Logs\Get\OmniChannel;
use \SDKRuntime\Models\DTO;

final class Step extends DTO
{
    public OmniChannel $channel;

    public string $from;
}
