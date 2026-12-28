<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundAppClipContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    #[Pattern('^[A-Z]{2}$')]
    public string $storeRegion;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
