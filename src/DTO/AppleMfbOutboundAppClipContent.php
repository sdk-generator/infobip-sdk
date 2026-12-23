<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundAppClipContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    #[Pattern('^[A-Z]{2}$')]
    public string $storeRegion;

    #[Pattern(''), Length(min: 1)]
    public string $url;
}
