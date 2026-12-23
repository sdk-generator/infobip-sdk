<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailUrlOptions extends DTO
{
    public bool $track;

    public bool $trackClicks;

    public bool $trackOpens;

    public string $trackingPixelPosition;

    #[Pattern('')]
    public string $trackingUrl;
}
