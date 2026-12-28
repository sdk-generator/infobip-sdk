<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ConferenceBroadcastWebrtcTextRequest extends DTO
{
    public string $text;
}
