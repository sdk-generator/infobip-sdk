<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageListSectionArray;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageListBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Pattern('')]
    public string $imageUrl;

    #[Required, Length(min: 1)]
    public MessagesApiMessageListSectionArray $sections;

    public string $subtext;

    #[Required, Length(min: 1)]
    public string $text;
}
