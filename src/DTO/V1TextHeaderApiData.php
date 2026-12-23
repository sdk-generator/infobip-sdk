<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTemplateHeaderType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class V1TextHeaderApiData extends DTO
{
    public MessagesApiTemplateHeaderType $format;

    #[Length(min: 1)]
    public string $text;
}
