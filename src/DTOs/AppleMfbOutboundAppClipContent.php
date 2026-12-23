<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type18;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundAppClipContent extends DTO
{
    public Type18 $type;

    #[Pattern('^[A-Z]{2}$')]
    public string $storeRegion;

    #[Pattern(''), Length(min: 1)]
    public string $url;
}
