<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberOutboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundVideoContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    public ButtonWithOptionalAction $button;

    #[Length(min: 1, max: 30)]
    public string $buttonTitle;

    #[Required]
    public string $mediaDuration;

    #[Required, Pattern(''), Length(min: 0, max: 1000)]
    public string $mediaUrl;

    #[Length(min: 1, max: 1000)]
    public string $text;

    #[Required, Pattern(''), Length(min: 0, max: 1000)]
    public string $thumbnailUrl;
}
