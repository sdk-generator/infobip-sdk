<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InAppStyle;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class NotificationOptions extends DTO
{
    #[RequestOnly, Format('int32')]
    public int $badge;

    #[RequestOnly]
    public string $category;

    #[RequestOnly]
    public string $contentUrl;

    #[RequestOnly]
    public InAppStyle $inAppStyle;

    #[RequestOnly]
    public string $inboxTopic;

    #[RequestOnly]
    public bool $isSilent;

    #[RequestOnly]
    public bool $soundEnabled;

    #[RequestOnly]
    public string $soundName;

    #[RequestOnly]
    public string $title;

    #[RequestOnly]
    public bool $vibrationEnabled;

    #[RequestOnly]
    public string $webViewUrl;
}
