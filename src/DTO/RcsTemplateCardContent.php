<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    MessagesApiMessageCardOptionsAlignmentEnum, MessagesApiMessageCardOptionsOrientationEnum, RcsTemplateContentType
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateCardContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    public MessagesApiMessageCardOptionsAlignmentEnum $alignment;

    public RcsTemplateInnerCardContent $content;

    public MessagesApiMessageCardOptionsOrientationEnum $orientation;
}
