<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Direction3;
use \SDKRuntime\Models\DTO;

final class LastMessageData extends DTO
{
    public string $channel;

    public Direction3 $direction;

    public string $from;

    public string $to;
}
