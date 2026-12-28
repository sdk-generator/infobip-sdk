<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiTemplateHeaderType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateDocumentHeader extends DTO
{
    #[Required]
    public MessagesApiTemplateHeaderType $type;

    #[Required, Length(min: 1)]
    public string $filename;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
