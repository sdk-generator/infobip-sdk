<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageProductSectionArray;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageProductBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Required, Length(min: 1)]
    public string $catalogId;

    #[Required, Length(min: 1)]
    public MessagesApiMessageProductSectionArray $sections;

    public string $text;
}
