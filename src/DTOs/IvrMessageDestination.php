<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IvrMessageDestination extends DTO
{
    public string $messageId;

    #[Required, Length(min: 1)]
    public string $to;
}
