<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class FormatAwareOpenChannelEvents extends DTO
{
    #[Wire('event')]
    public const string EVENT = 'DELIVERY';

    #[Required]
    public string $format;
}
