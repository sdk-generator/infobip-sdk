<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageAuthenticationRequestBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Pattern('')]
    public string $imageUrl;

    public Strings $scopes;

    #[Required, Length(min: 1)]
    public string $text;
}
