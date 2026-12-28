<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundImageContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    #[Length(min: 0, max: 3500)]
    public string $caption;

    #[Length(min: 0, max: 3500)]
    public string $header;

    #[Required, Pattern(''), Length(min: 0, max: 1000)]
    public string $url;
}
