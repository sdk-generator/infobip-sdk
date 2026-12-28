<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Orientation, OttAlignment, RcsTemplateContentType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateCardContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    #[Required]
    public OttAlignment $alignment;

    #[Required]
    public RcsTemplateInnerCardContent $content;

    #[Required]
    public Orientation $orientation;
}
