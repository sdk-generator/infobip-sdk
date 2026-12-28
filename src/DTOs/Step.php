<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Step\OmniChannel;
use \SDKRuntime\Models\DTO;

final class Step extends DTO
{
    public OmniChannel $channel;

    public string $from;
}
