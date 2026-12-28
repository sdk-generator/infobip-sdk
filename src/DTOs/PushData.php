<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\PushData\CustomPayload;
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\TimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class PushData extends DTO
{
    #[RequestOnly]
    public CustomPayload $customPayload;

    #[RequestOnly]
    public Strings $deviceSubscriptions;

    #[RequestOnly]
    public bool $includeNotificationsDisabledDevices;

    #[RequestOnly]
    public NotificationOptions $notificationOptions;

    #[RequestOnly]
    public Strings $personSubscriptions;

    #[RequestOnly]
    public bool $targetOnlyPrimaryDevices;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit $validityPeriodTimeUnit;
}
