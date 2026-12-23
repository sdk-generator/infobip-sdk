<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageProductBodySections;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageProductBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Length(min: 1)]
    public string $catalogId;

    #[Items(min: 1)]
    public MessagesApiMessageProductBodySections $sections;

    public string $text;
}
