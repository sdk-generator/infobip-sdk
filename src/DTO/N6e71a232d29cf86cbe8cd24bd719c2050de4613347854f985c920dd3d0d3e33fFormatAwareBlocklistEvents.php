<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33BlocklistEventType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fFormatAwareBlocklistEvents extends DTO
{
    #[Required]
    public N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33BlocklistEventType $event;

    #[Required]
    public string $format;
}
