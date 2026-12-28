<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushRequest\{CustomPayload, To};
use \InfobipSDK\Enums\ValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class PushRequest extends DTO
{
    public string $callbackData;

    public CustomPayload $customPayload;

    #[Required, Length(min: 1, max: 80)]
    public string $from;

    public PushRequestNotificationOptions $notificationOptions;

    public string $notifyContentType;

    public string $notifyUrl;

    public string $sendAt;

    public bool $targetOnlyPrimaryDevices;

    #[Required, Length(min: 1, max: 4000)]
    public string $text;

    #[Required]
    public To $to;

    #[Range(min: 0)]
    public int $validityPeriod;

    public ValidityPeriodTimeUnit $validityPeriodTimeUnit;
}
