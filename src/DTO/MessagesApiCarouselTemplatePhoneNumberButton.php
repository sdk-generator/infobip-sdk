<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiCarouselTemplateButtonType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiCarouselTemplatePhoneNumberButton extends DTO
{
    #[Required]
    public MessagesApiCarouselTemplateButtonType $type;
}
