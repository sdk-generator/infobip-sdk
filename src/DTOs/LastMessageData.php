<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LastMessageDataDirection;
use \SDKRuntime\Models\DTO;

final class LastMessageData extends DTO
{
    public string $channel;

    public LastMessageDataDirection $direction;

    public string $from;

    public string $to;
}
