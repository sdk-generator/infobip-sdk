<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallRecordingDirection;
use \SDKRuntime\Models\DTO;

final class LastMessageData extends DTO
{
    public string $channel;

    public CallRecordingDirection $direction;

    public string $from;

    public string $to;
}
