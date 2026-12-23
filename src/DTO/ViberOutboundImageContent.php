<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{MessagesApiMessageImageFormat, MessagesApiMessageImageRatio, ViberOutboundContentType};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ViberOutboundImageContent extends DTO
{
    #[Required]
    public ViberOutboundContentType $type;

    public ButtonWithAction $button;

    #[Length(min: 0, max: 1000)]
    public string $imageAction;

    public MessagesApiMessageImageFormat $imageFormat;

    #[Pattern(''), Length(min: 0, max: 1000)]
    public string $mediaUrl;

    public MessagesApiMessageImageRatio $ratio;

    public bool $showImageInFullScreen;

    #[Length(min: 1, max: 1000)]
    public string $text;
}
