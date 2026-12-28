<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageCarouselCardBody extends DTO
{
    public MessagesApiMessageCardOptions $cardOptions;

    public bool $isVideo;

    public string $text;

    #[Pattern('')]
    public string $thumbnailUrl;

    public string $title;

    #[Pattern('')]
    public string $url;
}
