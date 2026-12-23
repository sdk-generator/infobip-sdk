<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\MessagesApiTemplateBodyType;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateTextBody extends DTO
{
    #[Required]
    public MessagesApiTemplateBodyType $type;

    #[AdditionalProperties]
    public StringMap $additionalProperties;
}
