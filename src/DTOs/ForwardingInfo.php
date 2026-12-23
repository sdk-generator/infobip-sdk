<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ForwardingInfo extends DTO
{
    public string $number;

    public string $reason;
}
