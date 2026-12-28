<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareEvent extends DTO
{
    #[Required]
    public string $event;

    #[Required]
    public string $format;
}
