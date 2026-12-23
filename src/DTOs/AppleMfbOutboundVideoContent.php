<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbOutboundVideoContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundVideoContent extends DTO
{
    public AppleMfbOutboundVideoContentType $type;

    #[Length(min: 0, max: 3500)]
    public string $caption;

    #[Length(min: 0, max: 3500)]
    public string $header;

    #[Pattern(''), Length(min: 1)]
    public string $url;
}
