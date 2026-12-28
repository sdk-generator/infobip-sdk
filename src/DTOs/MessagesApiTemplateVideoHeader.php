<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiTemplateHeaderType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateVideoHeader extends DTO
{
    #[Required]
    public MessagesApiTemplateHeaderType $type;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
