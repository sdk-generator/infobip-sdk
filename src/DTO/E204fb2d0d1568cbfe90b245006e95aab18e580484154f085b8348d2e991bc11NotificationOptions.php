<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppStyle;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11NotificationOptions extends DTO
{
    #[RequestOnly, Format('int32')]
    public int $badge;

    #[RequestOnly]
    public string $category;

    #[RequestOnly]
    public string $contentUrl;

    #[RequestOnly]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppStyle $inAppStyle;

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
