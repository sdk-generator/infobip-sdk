<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateDeliveryTrackingButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;

    #[Length(min: 0, max: 28)]
    public string $text;
}
