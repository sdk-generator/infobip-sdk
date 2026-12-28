<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DateTimeInterval extends DTO
{
    #[Required]
    public string $sentSince;

    #[Required]
    public string $sentUntil;
}
