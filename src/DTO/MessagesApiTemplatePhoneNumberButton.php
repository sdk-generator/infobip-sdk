<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplatePhoneNumberButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;
}
