<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiTemplateBodyType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateTextBody extends DTO
{
    #[Required]
    public MessagesApiTemplateBodyType $type;
}
