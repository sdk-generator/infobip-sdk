<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageListBodySections;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageListBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Pattern('')]
    public string $imageUrl;

    #[Items(min: 1)]
    public MessagesApiMessageListBodySections $sections;

    public string $subtext;

    #[Length(min: 1)]
    public string $text;
}
