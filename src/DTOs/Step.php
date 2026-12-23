<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OmniChannel2;
use \SDKRuntime\Models\DTO;

final class Step extends DTO
{
    public OmniChannel2 $channel;

    public string $from;
}
