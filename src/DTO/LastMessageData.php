<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallDirection;
use \SDKRuntime\Models\DTO;

final class LastMessageData extends DTO
{
    public string $channel;

    public CallDirection $direction;

    public string $from;

    public string $to;
}
