<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Failover extends DTO
{
    #[Required, Length(min: 1, max: 24)]
    public string $from;

    #[Required, Length(min: 1, max: 4096)]
    public string $text;
}
