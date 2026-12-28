<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ViberImageFormat, ViberImageRatio, ViberOutboundContentType};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundImageContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    public ButtonWithAction $button;

    #[Length(min: 0, max: 1000)]
    public string $imageAction;

    public ViberImageFormat $imageFormat;

    #[Required, Pattern(''), Length(min: 0, max: 1000)]
    public string $mediaUrl;

    public ViberImageRatio $ratio;

    public bool $showImageInFullScreen;

    #[Length(min: 1, max: 1000)]
    public string $text;
}
