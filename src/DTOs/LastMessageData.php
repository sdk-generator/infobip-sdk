<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WebrtcDirection;
use \SDKRuntime\Models\DTO;

final class LastMessageData extends DTO
{
    public string $channel;

    public WebrtcDirection $direction;

    public string $from;

    public string $to;
}
