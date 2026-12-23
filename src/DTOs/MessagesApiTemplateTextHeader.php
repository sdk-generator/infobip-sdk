<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\MessagesApiTemplateHeaderType;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateTextHeader extends DTO
{
    #[Required]
    public MessagesApiTemplateHeaderType $type;

    #[AdditionalProperties]
    public StringMap $additionalProperties;
}
