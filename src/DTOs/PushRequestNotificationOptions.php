<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{InAppExpirationTimeUnit, InAppStyle};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class PushRequestNotificationOptions extends DTO
{
    #[Format('int32')]
    public int $badge;

    public string $category;

    public string $contentUrl;

    public string $inAppDismissTitle;

    #[Range(min: 0)]
    public int $inAppExpirationPeriod;

    public InAppExpirationTimeUnit $inAppExpirationTimeUnit;

    public string $inAppOpenTitle;

    public InAppStyle $inAppStyle;

    public string $inboxTopic;

    public bool $isSilent;

    public PrimaryButtonAction $primaryButtonAction;

    public bool $showInApp;

    public bool $soundEnabled;

    public string $soundName;

    #[Length(min: 0, max: 45)]
    public string $title;

    public bool $vibrationEnabled;
}
