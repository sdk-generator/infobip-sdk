<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSimpleAppleMessagesForBusinessEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fFormatAwareAppleMessagesForBusinessEvents extends DTO
{
    #[Required]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSimpleAppleMessagesForBusinessEvents $event;

    #[Required]
    public string $format;
}
