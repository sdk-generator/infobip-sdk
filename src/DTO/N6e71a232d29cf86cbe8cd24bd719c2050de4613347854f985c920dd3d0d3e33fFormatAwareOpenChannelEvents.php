<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fFormatAwareOpenChannelEvents extends DTO
{
    #[Wire('event')]
    public const string EVENT = 'DELIVERY';

    #[Required]
    public string $format;
}
