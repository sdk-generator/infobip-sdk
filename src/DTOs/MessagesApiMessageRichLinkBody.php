<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageRichLinkBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public string $buttonText;

    public MessagesApiMessageCardOptions $cardOptions;

    public bool $isVideo;

    #[Required, Pattern(''), Length(min: 1)]
    public string $redirectUrl;

    #[Required, Length(min: 1)]
    public string $text;

    #[Pattern('')]
    public string $thumbnailUrl;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;
}
