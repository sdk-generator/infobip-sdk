<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class EmailUrlOptions extends DTO
{
    public bool $track;

    public bool $trackClicks;

    public bool $trackOpens;

    public string $trackingPixelPosition;

    #[Pattern('')]
    public string $trackingUrl;
}
