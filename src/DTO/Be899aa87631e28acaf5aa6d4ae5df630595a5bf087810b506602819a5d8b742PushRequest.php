<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestCustomPayload,
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestTo
};
use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequest extends DTO
{
    public string $callbackData;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestCustomPayload $customPayload;

    #[Required, Length(min: 1, max: 80)]
    public string $from;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestNotificationOptions $notificationOptions;

    public string $notifyContentType;

    public string $notifyUrl;

    public string $sendAt;

    public bool $targetOnlyPrimaryDevices;

    #[Required, Length(min: 1, max: 4000)]
    public string $text;

    #[Required]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushRequestTo $to;

    #[Range(min: 0)]
    public int $validityPeriod;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit $validityPeriodTimeUnit;
}
