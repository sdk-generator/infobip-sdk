<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Alignment2, Orientation, RcsTemplateContentType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateCardContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    public Alignment2 $alignment;

    public RcsTemplateInnerCardContent $content;

    public Orientation $orientation;
}
