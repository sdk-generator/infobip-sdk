<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundAppClipContent extends DTO
{
    public AppleMfbOutboundAppClipContentType $type;

    #[Pattern('^[A-Z]{2}$')]
    public string $storeRegion;

    #[Pattern(''), Length(min: 1)]
    public string $url;
}
