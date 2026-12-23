<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppExpirationTimeUnit,
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppStyle
};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestNotificationOptions extends DTO
{
    #[Format('int32')]
    public int $badge;

    public string $category;

    public string $contentUrl;

    public string $inAppDismissTitle;

    #[Range(min: 0)]
    public int $inAppExpirationPeriod;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppExpirationTimeUnit $inAppExpirationTimeUnit;

    public string $inAppOpenTitle;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppStyle $inAppStyle;

    public string $inboxTopic;

    public bool $isSilent;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PrimaryButtonAction $primaryButtonAction;

    public bool $showInApp;

    public bool $soundEnabled;

    public string $soundName;

    #[Length(min: 0, max: 45)]
    public string $title;

    public bool $vibrationEnabled;
}
